<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductHistory;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $range = in_array($request->query('range'), ['today', '7', '30'], true)
            ? $request->query('range')
            : '7';

        $now = now();
        $start = match ($range) {
            'today' => $now->copy()->startOfDay(),
            '7'     => $now->copy()->subDays(6)->startOfDay(),
            '30'    => $now->copy()->subDays(29)->startOfDay(),
        };

        $limit = Settings::lowStock();

        // ---------- Abhi ki sthiti (date filter se alag) ----------
        $totalProducts = Product::count();
        $totalStock    = (int) Product::sum('stock');
        $stockValue    = (float) Product::sum(DB::raw('price * stock'));
        $outOfStock    = Product::where('stock', 0)->count();

        $lowStock = Product::with('category')
            ->where('stock', '<=', $limit)
            ->orderBy('stock')
            ->limit(8)
            ->get();

        $categories     = Category::withCount('products')->orderBy('name')->get();
        $categoryLabels = $categories->pluck('name')->all();
        $categoryCounts = $categories->pluck('products_count')->all();

        $uncategorized = Product::whereNull('category_id')->count();
        if ($uncategorized > 0) {
            $categoryLabels[] = __('Uncategorized');
            $categoryCounts[] = $uncategorized;
        }

        $top = Product::orderByDesc('stock')->limit(8)->get(['name', 'stock']);
        $topStockLabels = $top->pluck('name')->map(fn ($n) => Str::limit($n, 14))->all();
        $topStockValues = $top->pluck('stock')->all();

        $names = Category::pluck('name', 'id');
        $valueRows = Product::selectRaw('category_id, SUM(price * stock) as total')
            ->groupBy('category_id')
            ->get();
        $valueLabels = $valueRows
            ->map(fn ($r) => $r->category_id ? ($names[$r->category_id] ?? '-') : __('Uncategorized'))
            ->all();
        $valueData = $valueRows->map(fn ($r) => round((float) $r->total, 2))->all();

        // ---------- Chune hue samay ki sthiti ----------
        // Aaj: ghante ke hisaab se. 7 / 30 din: din ke hisaab se.
        $buckets = [];
        if ($range === 'today') {
            for ($h = 0; $h < 24; $h++) {
                $buckets[sprintf('%02d', $h)] = sprintf('%02d:00', $h);
            }
            $keyOf = fn ($date) => $date->format('H');
        } else {
            for ($day = $start->copy(); $day->lte($now); $day->addDay()) {
                $buckets[$day->format('Y-m-d')] = $day->translatedFormat('d M');
            }
            $keyOf = fn ($date) => $date->format('Y-m-d');
        }

        $zero = array_fill_keys(array_keys($buckets), 0);
        $added = $in = $out = $zero;

        Product::where('created_at', '>=', $start)
            ->get(['created_at'])
            ->each(function ($product) use (&$added, $keyOf) {
                $key = $keyOf($product->created_at);
                if (isset($added[$key])) {
                    $added[$key]++;
                }
            });

        // 'owner' scope ki wajah se sirf aapke apne products ki history
        $ownProductIds = Product::withTrashed()->select('id');

        $totalIn = 0;
        $totalOut = 0;

        ProductHistory::where('field', 'stock')
            ->where('created_at', '>=', $start)
            ->whereIn('product_id', $ownProductIds)
            ->get(['old_value', 'new_value', 'created_at'])
            ->each(function ($row) use (&$in, &$out, &$totalIn, &$totalOut, $keyOf) {
                $delta = (int) round($row->new_value - ($row->old_value ?? 0));
                $key = $keyOf($row->created_at);

                if ($delta > 0 && isset($in[$key])) {
                    $in[$key] += $delta;
                    $totalIn += $delta;
                } elseif ($delta < 0 && isset($out[$key])) {
                    $out[$key] += -$delta;
                    $totalOut += -$delta;
                }
            });

        $priceChanges = ProductHistory::where('field', 'price')
            ->whereNotNull('old_value')
            ->where('created_at', '>=', $start)
            ->whereIn('product_id', $ownProductIds)
            ->count();

        $periodNew = array_sum($added);

        $bucketLabels = array_values($buckets);
        $addedData = array_values($added);
        $inData = array_values($in);
        $outData = array_values($out);

        $recentActivities = Activity::where('action', 'not like', 'auth.%')
            ->latest('created_at')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'range', 'limit',
            'totalProducts', 'totalStock', 'stockValue', 'outOfStock', 'lowStock',
            'categoryLabels', 'categoryCounts', 'topStockLabels', 'topStockValues',
            'valueLabels', 'valueData',
            'bucketLabels', 'addedData', 'inData', 'outData',
            'periodNew', 'totalIn', 'totalOut', 'priceChanges',
            'recentActivities'
        ));
    }
}
