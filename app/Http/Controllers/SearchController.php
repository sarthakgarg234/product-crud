<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $pages = [
            [__('Dashboard'), route('dashboard'), 'bi-speedometer2'],
            [__('All Products'), route('products.index'), 'bi-grid'],
            [__('Add Product'), route('products.create'), 'bi-plus-circle'],
            [__('Categories'), route('categories.index'), 'bi-tags'],
            [__('Trash'), route('trash.index'), 'bi-trash3'],
            [__('Activity Log'), route('activity.index'), 'bi-clock-history'],
            [__('Profile'), route('profile.edit'), 'bi-person-gear'],
        ];

        if (Gate::allows('manage-users')) {
            $pages[] = [__('Users'), route('users.index'), 'bi-people'];
            $pages[] = [__('Add User'), route('users.create'), 'bi-person-plus'];
        }

        $pageItems = fn (array $list) => collect($list)->map(fn ($p) => [
            'title' => $p[0], 'subtitle' => null, 'url' => $p[1], 'icon' => $p[2], 'image' => null,
        ])->values()->all();

        // Box khulte hi (ya 2 se kam letters par) quick links
        if (mb_strlen($q) < 2) {
            return response()->json(['groups' => [
                ['title' => __('Quick links'), 'items' => $pageItems($pages)],
            ]]);
        }

        $like = '%' . addcslashes($q, '%_\\') . '%';
        $groups = [];

        $products = Product::with('category')
            ->where(fn ($w) => $w->where('name', 'like', $like)
            ->orWhere('description', 'like', $like)
            ->orWhere('sku', 'like', $like)
            ->orWhereHas('variants', fn ($v) => $v->where('sku', 'like', $like)))
            ->latest()
            ->limit(6)
            ->get();

        if ($products->isNotEmpty()) {
            $groups[] = [
                'title' => __('Products'),
                'items' => $products->map(fn ($p) => [
                    'title'    => $p->name,
                    'subtitle' => '$' . number_format($p->price, 2)
                        . ' · ' . ($p->category->name ?? __('No category'))
                        . ' · ' . $p->stock . ' in stock',
                    'url'      => route('products.show', $p),
                    'icon'     => 'bi-box-seam',
                    'image'    => $p->image_url,
                ])->all(),
            ];
        }

        $categories = Category::withCount('products')
            ->where('name', 'like', $like)
            ->limit(5)
            ->get();

        if ($categories->isNotEmpty()) {
            $groups[] = [
                'title' => __('Categories'),
                'items' => $categories->map(fn ($c) => [
                    'title'    => $c->name,
                    'subtitle' => $c->products_count . ' products',
                    'url'      => route('products.index', ['category' => $c->id]),
                    'icon'     => 'bi-tags',
                    'image'    => null,
                ])->all(),
            ];
        }

        if (Gate::allows('manage-users')) {
            $users = User::where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like))
                ->limit(5)
                ->get();

            if ($users->isNotEmpty()) {
                $groups[] = [
                    'title' => __('Users'),
                    'items' => $users->map(fn ($u) => [
                        'title'    => $u->name,
                        'subtitle' => $u->email,
                        'url'      => route('users.show', $u),
                        'icon'     => 'bi-person',
                        'image'    => null,
                    ])->all(),
                ];
            }
        }

        $matchedPages = array_filter(
            $pages,
            fn ($p) => str_contains(mb_strtolower($p[0]), mb_strtolower($q))
        );
        if ($matchedPages) {
            $groups[] = ['title' => __('Pages'), 'items' => $pageItems($matchedPages)];
        }

        return response()->json(['groups' => $groups]);
    }
}