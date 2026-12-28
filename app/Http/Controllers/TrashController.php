<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class TrashController extends Controller
{
    public function index()
    {
        $products = Product::onlyTrashed()
            ->with('category')
            ->latest('deleted_at')
            ->paginate(10);

        return view('trash.index', compact('products'));
    }

    public function restore(Product $product)
    {
        abort_unless($product->trashed(), 404);

        $product->restore();

        return redirect()->route('trash.index')->with('success', __('Product restored.'));
    }

    public function forceDelete(Product $product)
    {
        abort_unless($product->trashed(), 404);

        $this->purge($product);

        return redirect()->route('trash.index')->with('success', __('Product permanently deleted.'));
    }

    public function empty()
    {
        Product::onlyTrashed()->with('images')->get()->each(fn ($product) => $this->purge($product));

        return redirect()->route('trash.index')->with('success', __('Trash emptied.'));
    }

    /** Product ki main image aur poori gallery disk se hatao, phir permanent delete */
    private function purge(Product $product): void
    {
        $paths = $product->images()->pluck('path')->push($product->image)->filter()->unique();

        foreach ($paths as $path) {
            Storage::disk('public')->delete($path);
        }

        $product->forceDelete();
    }
}
