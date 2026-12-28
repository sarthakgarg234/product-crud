<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $activities = Activity::query()
            ->when($request->type === 'product', fn ($q) => $q->where('subject_type', Product::class))
            ->when($request->type === 'category', fn ($q) => $q->where('subject_type', Category::class))
            ->when($request->type === 'account', fn ($q) => $q->where(function ($w) {
                $w->whereNull('subject_type')->orWhere('subject_type', User::class);
            }))
            ->when($request->filled('action'), fn ($q) => $q->where('action', $request->action))
            ->when($request->filled('product'), fn ($q) => $q
            ->where('subject_type', Product::class)
            ->where('subject_id', $request->product))
            ->latest('created_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('activity.index', compact('activities'));
    }
}