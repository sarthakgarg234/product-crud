<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Activity;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalStock    = (int) Product::sum('stock');
        $stockValue    = (float) Product::sum(DB::raw('price * stock'));
        $outOfStock    = Product::where('stock', 0)->count();

        // 10 ya usse kam stock (out of stock bhi isme aata hai)
        $lowStock = Product::with('category')->where('stock', '<=', 10)->orderBy('stock')->limit(8)->get();

        // Chart 1: category ke hisaab se products
        $categories     = Category::withCount('products')->orderBy('name')->get();
        $categoryLabels = $categories->pluck('name')->all();
        $categoryCounts = $categories->pluck('products_count')->all();

        $uncategorized = Product::whereNull('category_id')->count();
        if ($uncategorized > 0) {
            $categoryLabels[] = __('Uncategorized');
            $categoryCounts[] = $uncategorized;
        }

        // Chart 2: sabse zyada stock wale 8 products
        $top = Product::orderByDesc('stock')->limit(8)->get(['name', 'stock']);
        $topStockLabels = $top->pluck('name')->map(fn ($n) => Str::limit($n, 14))->all();
        $topStockValues = $top->pluck('stock')->all();

        // Login/logout jaise events nahi, sirf asli changes
        $recentActivities = Activity::where('action', 'not like', 'auth.%')
            ->latest('created_at')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts', 'totalStock', 'stockValue', 'outOfStock', 'lowStock',
            'categoryLabels', 'categoryCounts', 'topStockLabels', 'topStockValues',
            'recentActivities'
        ));
    }
}