<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    public const MAX_IMAGES = 8;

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
            ->when($foreign, fn ($q) => $q
                ->withoutGlobalScope('owner')
                ->with('user:id,name')
                ->when($owner !== 'all', fn ($w) => $w->where('products.user_id', (int) $owner)))
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->category, fn ($q, $c) => $q->where('category_id', $c))
            ->when($request->filled('min_price'), fn ($q) => $q->where('price', '>=', $request->min_price))
            ->when($request->filled('max_price'), fn ($q) => $q->where('price', '<=', $request->max_price))
            ->orderBy($column, $direction)
            ->paginate(8)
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
        $data = $request->validate($this->rules());

        if ($error = $this->imageLimitError($request)) {
            return back()->withErrors(['images' => $error])->withInput();
        }

        $product = Product::create(
            Arr::only($data, ['name', 'category_id', 'description', 'price', 'stock'])
        );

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
        ]);

        // Activity: admin ko us user ki bhi dikhe, isliye 'owner' scope hatate hain
        $activityQuery = $readonly
            ? Activity::withoutGlobalScope('owner')
                ->where('subject_type', Product::class)
                ->where('subject_id', $product->id)
            : $product->activities();

        $history = (clone $activityQuery)->latest('created_at')->latest('id')->limit(10)->get();
        $historyTotal = (clone $activityQuery)->count();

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
        $product->load(['images' => fn ($q) => $q->orderBy('position')->orderBy('id')]);
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules());

        if ($error = $this->imageLimitError($request, $product)) {
            return back()->withErrors(['images' => $error])->withInput();
        }

        $product->update(
            Arr::only($data, ['name', 'category_id', 'description', 'price', 'stock'])
        );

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

    private function rules(): array
    {
        return [
            'name'            => 'required|string|max:255',
            'category_id'     => ['nullable', Rule::exists('categories', 'id')->where('user_id', auth()->id())],
            'description'     => 'nullable|string',
            'price'           => 'required|numeric|min:0',
            'stock'           => 'required|integer|min:0',
            'images'          => ['nullable', 'array'],
            'images.*'        => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'main_image'      => ['nullable', 'regex:/^(existing|new)-\d+$/'],
            'remove_images'   => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
        ];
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
