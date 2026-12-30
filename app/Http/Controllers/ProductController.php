<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public const MAX_IMAGES = 8;
    public const MAX_VARIANTS = 50;

    public function index(Request $request)
    {
        $sortMap = [
            'newest'     => ['created_at', 'desc'],
            'oldest'     => ['created_at', 'asc'],
            'price_low'  => ['price', 'asc'],
            'price_high' => ['price', 'desc'],
            'stock_low'  => ['stock', 'asc'],
            'stock_high' => ['stock', 'desc'],
            'name'       => ['name', 'asc'],
        ];
        [$column, $direction] = $sortMap[$request->sort] ?? $sortMap['newest'];

        // Admin dusre users ke products bhi dekh sakta hai (sirf padhne ke liye)
        $isAdmin = Gate::allows('manage-users');
        $owner = $isAdmin ? (string) $request->input('owner', 'mine') : 'mine';
        $foreign = $owner !== 'mine';

        $products = Product::query()
            ->with(['category' => fn ($q) => $q->withoutGlobalScope('owner')])
            ->withCount(['variants' => fn ($q) => $q->withoutGlobalScope('owner')])
            ->when($foreign, fn ($q) => $q
                ->withoutGlobalScope('owner')
                ->with('user:id,name')
                ->when($owner !== 'all', fn ($w) => $w->where('products.user_id', (int) $owner)))
            // Naam, SKU ya kisi variant ke SKU se dhoondho (barcode scanner bhi yahi chalta hai)
            ->when($request->search, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$s}%")
                ->orWhere('sku', 'like', "%{$s}%")
                ->orWhereHas('variants', fn ($v) => $v->withoutGlobalScope('owner')->where('sku', 'like', "%{$s}%"))))
            ->when($request->category, fn ($q, $c) => $q->where('category_id', $c))
            ->when($request->filled('min_price'), fn ($q) => $q->where('price', '>=', $request->min_price))
            ->when($request->filled('max_price'), fn ($q) => $q->where('price', '<=', $request->max_price))
            ->orderBy($column, $direction)
            ->paginate(Settings::perPage())
            ->withQueryString();

        // Last page ka last item delete hone par ek page peeche bhejo
        if ($products->isEmpty() && $products->currentPage() > 1) {
            return redirect()->route('products.index',
                array_merge($request->query(), ['page' => $products->lastPage()]));
        }

        // AJAX request: sirf table HTML wapas bhejo
        if ($request->ajax()) {
            return view('products._table', compact('products', 'foreign'))->render();
        }

        $categories = Category::orderBy('name')->get();
        $owners = $isAdmin ? User::orderBy('name')->get(['id', 'name']) : collect();

        return view('products.index', compact('products', 'categories', 'foreign', 'owners'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules($request), [], $this->attributeNames());

        if ($error = $this->imageLimitError($request)) {
            return back()->withErrors(['images' => $error])->withInput();
        }

        $variantRows = $this->variantRows($request);

        $attributes = Arr::only($data, ['name', 'sku', 'category_id', 'description', 'price', 'stock']);
        if ($variantRows) {
            // Variants hon to product ka stock = sabka jod
            $attributes['stock'] = array_sum(array_column($variantRows, 'stock'));
        }

        $product = Product::create($attributes);

        $this->syncVariants($product, $variantRows);
        $this->syncImages($request, $product);

        return redirect()->route('products.index')
            ->with('success', __('Product created successfully.'));
    }

    public function show(Product $product)
    {
        return $this->renderShow($product, false);
    }

    /** Admin: kisi bhi user ka product (sirf padhne ke liye) */
    public function adminShow(int $id)
    {
        $product = Product::withoutGlobalScope('owner')->findOrFail($id);

        return $this->renderShow($product, true);
    }

    private function renderShow(Product $product, bool $readonly)
    {
        $product->load([
            'category' => fn ($q) => $q->withoutGlobalScope('owner'),
            'user:id,name',
            'images'   => fn ($q) => $q->orderBy('position')->orderBy('id'),
            'variants' => fn ($q) => $q->withoutGlobalScope('owner')->orderBy('position')->orderBy('id'),
        ]);

        // Activity: admin ko us user ki bhi dikhe, isliye 'owner' scope hatate hain
        $activityQuery = $readonly
            ? Activity::withoutGlobalScope('owner')
                ->where('subject_type', Product::class)
                ->where('subject_id', $product->id)
            : $product->activities();

        $history = (clone $activityQuery)->latest('created_at')->latest('id')->limit(10)->get();
        $historyTotal = (clone $activityQuery)->count();

        // Stock aur price history (charts ke liye)
        $changes = $product->histories()->with('user:id,name')->orderBy('id')->get();

        $series = function (string $field) use ($changes) {
            $rows = $changes->where('field', $field)->values();

            return [
                'labels' => $rows->map(fn ($r) => $r->created_at->format('d M, h:i A'))->all(),
                'data'   => $rows->pluck('new_value')->all(),
            ];
        };

        $priceChart = $series('price');
        $stockChart = $series('stock');
        $recentChanges = $changes->sortByDesc('id')->take(15)->values();

        return view('products.show', compact(
            'product', 'history', 'historyTotal', 'priceChart', 'stockChart', 'recentChanges', 'readonly'
        ));
    }

    public function edit(Product $product)
    {
        $product->load([
            'images'   => fn ($q) => $q->orderBy('position')->orderBy('id'),
            'variants' => fn ($q) => $q->orderBy('position')->orderBy('id'),
        ]);
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules($request, $product), [], $this->attributeNames());

        if ($error = $this->imageLimitError($request, $product)) {
            return back()->withErrors(['images' => $error])->withInput();
        }

        $variantRows = $this->variantRows($request);

        $attributes = Arr::only($data, ['name', 'sku', 'category_id', 'description', 'price', 'stock']);
        if ($variantRows) {
            $attributes['stock'] = array_sum(array_column($variantRows, 'stock'));
        }

        $product->update($attributes);

        $this->syncVariants($product, $variantRows);
        $this->syncImages($request, $product);

        return redirect()->route('products.index')
            ->with('success', __('Product updated successfully.'));
    }

    public function destroy(Request $request, Product $product)
    {
        $product->delete(); // soft delete: data aur images trash me safe

        if ($request->expectsJson()) {
            return response()->json(['message' => __('Product moved to trash.')]);
        }

        return redirect()->route('products.index')
            ->with('success', __('Product moved to trash.'));
    }

    /** Barcode / QR labels print karne ka page */
    public function labels(Product $product)
    {
        $product->load(['variants' => fn ($q) => $q->orderBy('position')->orderBy('id')]);

        $items = $product->variants->isNotEmpty()
            ? $product->variants->map(fn ($v) => [
                'title'    => $product->name,
                'subtitle' => $v->name,
                'sku'      => $v->sku,
                'price'    => Settings::money($v->price ?? $product->price),
            ])
            : collect([[
                'title'    => $product->name,
                'subtitle' => null,
                'sku'      => $product->sku,
                'price'    => Settings::money($product->price),
            ]])->filter(fn ($item) => $item['sku']);

        if ($items->isEmpty()) {
            return redirect()->route('products.edit', $product)
                ->with('error', __('Add a SKU to this product first.'));
        }

        return view('products.labels', ['product' => $product, 'items' => $items->values()]);
    }

    public function bulk(Request $request)
    {
        $data = $request->validate([
            'action'      => ['required', Rule::in(['delete', 'category', 'stock'])],
            'ids'         => ['required', 'array', 'min:1', 'max:200'],
            'ids.*'       => ['integer'],
            'category_id' => ['nullable', Rule::exists('categories', 'id')->where('user_id', auth()->id())],
            'stock_mode'  => ['required_if:action,stock', 'nullable', Rule::in(['set', 'add', 'subtract'])],
            'stock_value' => ['required_if:action,stock', 'nullable', 'integer', 'min:0', 'max:1000000'],
        ]);

        // 'owner' scope ki wajah se sirf aapke apne products milenge
        $products = Product::whereIn('id', $data['ids'])->get();

        // Variants wale products ka stock variants se aata hai, bulk se nahi badalta
        if ($data['action'] === 'stock') {
            $products = $products->reject(fn ($product) => $product->variants()->exists());
        }

        Product::$historySource = 'bulk'; // history me "bulk" likha aayega

        try {
            DB::transaction(function () use ($data, $products) {
                foreach ($products as $product) {
                    match ($data['action']) {
                        'delete'   => $product->delete(), // soft delete: Trash me
                        'category' => $product->update(['category_id' => $data['category_id'] ?? null]),
                        'stock'    => $product->update([
                            'stock' => $this->newStock($product->stock, $data['stock_mode'], (int) $data['stock_value']),
                        ]),
                    };
                }
            });
        } finally {
            Product::$historySource = 'edit';
        }

        $count = $products->count();

        return response()->json([
            'count'   => $count,
            'message' => match ($data['action']) {
                'delete'   => __(':p0 product(s) moved to Trash.', ['p0' => $count]),
                'category' => __('Category updated for :p0 product(s).', ['p0' => $count]),
                'stock'    => __('Stock updated for :p0 product(s).', ['p0' => $count]),
            },
        ]);
    }

    private function newStock(int $current, string $mode, int $value): int
    {
        return match ($mode) {
            'set'      => $value,
            'add'      => $current + $value,
            'subtract' => max(0, $current - $value), // stock minus me nahi jayega
        };
    }

    private function rules(Request $request, ?Product $product = null): array
    {
        $userId = auth()->id();

        return [
            'name'        => 'required|string|max:255',
            'category_id' => ['nullable', Rule::exists('categories', 'id')->where('user_id', $userId)],
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',

            // SKU har user ke andar alag, aur product/variant dono me milkar bhi alag
            'sku' => [
                'nullable', 'string', 'max:64',
                Rule::unique('products', 'sku')->where('user_id', $userId)->ignore($product?->id),
                function ($attribute, $value, $fail) {
                    if ($value && ProductVariant::where('sku', $value)->exists()) {
                        $fail(__('This SKU is already in use.'));
                    }
                },
            ],

            'variants'          => ['nullable', 'array', 'max:' . self::MAX_VARIANTS],
            'variants.*.id'     => ['nullable', 'integer'],
            'variants.*.name'   => ['required', 'string', 'max:120'],
            'variants.*.price'  => ['nullable', 'numeric', 'min:0'],
            'variants.*.stock'  => ['required', 'integer', 'min:0'],
            'variants.*.sku'    => [
                'required', 'string', 'max:64', 'distinct:ignore_case',
                function ($attribute, $value, $fail) use ($request, $product) {
                    $rowId = $request->input(Str::beforeLast($attribute, '.sku') . '.id');

                    $usedByVariant = ProductVariant::where('sku', $value)
                        ->when($rowId, fn ($q) => $q->where('id', '!=', $rowId))
                        ->exists();

                    $usedByProduct = Product::where('sku', $value)
                        ->when($product, fn ($q) => $q->where('id', '!=', $product->id))
                        ->exists();

                    if ($usedByVariant || $usedByProduct || strcasecmp((string) $value, (string) $request->input('sku')) === 0) {
                        $fail(__('This SKU is already in use.'));
                    }
                },
            ],

            'images'          => ['nullable', 'array'],
            'images.*'        => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'main_image'      => ['nullable', 'regex:/^(existing|new)-\d+$/'],
            'remove_images'   => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
        ];
    }

    private function attributeNames(): array
    {
        return [
            'variants.*.name'  => __('variant name'),
            'variants.*.sku'   => __('variant SKU'),
            'variants.*.price' => __('variant price'),
            'variants.*.stock' => __('variant stock'),
        ];
    }

    /** Form se aayi variant rows, saaf-suthri */
    private function variantRows(Request $request): array
    {
        return collect($request->input('variants', []))
            ->map(fn ($row) => [
                'id'    => ! empty($row['id']) ? (int) $row['id'] : null,
                'name'  => trim($row['name']),
                'sku'   => trim($row['sku']),
                'price' => ($row['price'] ?? '') === '' ? null : number_format((float) $row['price'], 2, '.', ''),
                'stock' => (int) $row['stock'],
            ])
            ->values()
            ->all();
    }

    /** Variants: form me jo nahi bache wo hatao, baaki naye banao ya update karo */
    private function syncVariants(Product $product, array $rows): void
    {
        $changed = false;

        $keepIds = array_values(array_filter(array_column($rows, 'id')));

        $removed = $product->variants()->whereNotIn('id', $keepIds)->get();
        foreach ($removed as $variant) {
            $variant->delete();
            $changed = true;
        }

        foreach ($rows as $position => $row) {
            $data = [
                'name'     => $row['name'],
                'sku'      => $row['sku'],
                'price'    => $row['price'],
                'stock'    => $row['stock'],
                'position' => $position + 1,
            ];

            $variant = $row['id'] ? $product->variants()->find($row['id']) : null;

            if ($variant) {
                $variant->fill($data);
                if ($variant->isDirty(['name', 'sku', 'price', 'stock'])) {
                    $changed = true;
                }
                $variant->save();
            } else {
                $product->variants()->create($data);
                $changed = true;
            }
        }

        if ($changed) {
            Activity::log('updated', $product, [], 'Product "' . $product->name . '" variants updated');
        }
    }

    /** Kul images (purani - hatayi gayi + nayi) limit se zyada to error text */
    private function imageLimitError(Request $request, ?Product $product = null): ?string
    {
        $existing = $product ? $product->images()->count() : 0;
        $removed = $product
            ? $product->images()->whereIn('id', $request->input('remove_images', []))->count()
            : 0;
        $new = count($request->file('images', []));

        return ($existing - $removed + $new) > self::MAX_IMAGES
            ? __('A product can have at most :p0 images.', ['p0' => self::MAX_IMAGES])
            : null;
    }

    /** Gallery: hatana, nayi images jodna, main image chunna */
    private function syncImages(Request $request, Product $product): void
    {
        $changed = false;
        $oldMainId = $product->images()->where('is_main', true)->value('id');

        // 1. Hatayi gayi images (file bhi disk se)
        $removeIds = array_map('intval', (array) $request->input('remove_images', []));
        if ($removeIds) {
            $product->images()->whereIn('id', $removeIds)->get()->each(function ($image) use (&$changed) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
                $changed = true;
            });
        }

        // 2. Nayi images (form me jis order me thi usi order me)
        $created = [];
        $position = (int) $product->images()->max('position');
        foreach ($request->file('images', []) as $index => $file) {
            $created[(int) $index] = $product->images()->create([
                'path'     => $file->store('products', 'public'),
                'position' => ++$position,
            ]);
            $changed = true;
        }

        // 3. Main image: user ki choice, warna purani main, warna pehli image
        $main = null;
        if (preg_match('/^(existing|new)-(\d+)$/', (string) $request->input('main_image'), $m)) {
            $main = $m[1] === 'new'
                ? ($created[(int) $m[2]] ?? null)
                : $product->images()->find((int) $m[2]);
        }
        $main ??= $product->images()->where('is_main', true)->first();
        $main ??= $product->images()->orderBy('position')->orderBy('id')->first();

        $product->images()->update(['is_main' => false]);
        $main?->update(['is_main' => true]);

        if ($main?->id !== $oldMainId) {
            $changed = true;
        }

        // products.image me main image ka path (list/search sab yahi use karte hain)
        $product->image = $main?->path;
        $product->saveQuietly();

        if ($changed) {
            Activity::log('updated', $product, [], 'Product "' . $product->name . '" gallery updated');
        }
    }
}
