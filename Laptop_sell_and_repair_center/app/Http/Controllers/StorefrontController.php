<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\RepairService;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function home()
    {
        return view('home', [
            'featured' => Product::with('brand')->where('featured', true)->where('stock', '>', 0)->take(4)->get(),
            'latest' => Product::with('brand')->where('stock', '>', 0)->latest()->take(4)->get(),
            'brands' => Brand::withCount('products')->orderBy('name')->get(),
            'services' => RepairService::where('active', true)->orderBy('starting_price')->take(3)->get(),
        ]);
    }

    public function shop(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'brand' => ['nullable', 'integer', 'exists:brands,id'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'processor' => ['nullable', 'string', 'max:120'],
            'ram' => ['nullable', 'integer', 'in:8,16,32,64'],
            'min_price' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'max:99999999', 'gte:min_price'],
        ]);

        $products = Product::with(['brand', 'category'])->where('stock', '>', 0)
            ->when($request->filled('q'), fn ($query) => $query->where(function ($subQuery) use ($request) {
                $term = '%'.$request->string('q').'%';
                $subQuery->where('name', 'like', $term)
                    ->orWhere('processor', 'like', $term)
                    ->orWhereHas('brand', fn ($brand) => $brand->where('name', 'like', $term));
            }))
            ->when($request->filled('brand'), fn ($query) => $query->where('brand_id', $request->integer('brand')))
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->when($request->filled('processor'), fn ($query) => $query->where('processor', 'like', '%'.$request->string('processor').'%'))
            ->when($request->filled('ram'), fn ($query) => $query->where('ram_gb', $request->integer('ram')))
            ->when($request->filled('min_price'), fn ($query) => $query->where('price', '>=', $request->input('min_price')))
            ->when($request->filled('max_price'), fn ($query) => $query->where('price', '<=', $request->input('max_price')))
            ->orderByDesc('featured')->latest()
            ->paginate(12)->withQueryString();

        return view('shop.index', [
            'products' => $products,
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function product(Product $product)
    {
        abort_if($product->stock < 1, 404);
        $product->load(['brand', 'category']);

        return view('shop.show', compact('product'));
    }
}
