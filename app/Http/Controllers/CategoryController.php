<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('categories', 'name')->where('user_id', $request->user()->id),
            ],
        ]);

        Category::create(['name' => $request->name]);

        return back()->with('success', __('Category added.'));
    }

    public function destroy(Category $category)
    {
        $category->delete(); // is category ke products "Uncategorized" ho jayenge

        return back()->with('success', __('Category deleted.'));
    }
}