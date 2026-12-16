<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->withCount(['products' => fn ($q) => $q->where('is_active', true)])->orderBy('name')->get();
        $products = Product::with('category')->where('is_active', true)
            ->when($request->filled('category'), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $request->category)))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($s) => $s->where('name', 'like', '%'.$request->q.'%')->orWhere('description', 'like', '%'.$request->q.'%')))
            ->latest()->paginate(12)->withQueryString();
        $featured = Product::with('category')->where('is_active', true)->where('is_featured', true)->latest('updated_at')->get();
        return view('shop.home', compact('categories', 'products', 'featured'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->load(['category', 'images']);
        $related = Product::with('category')->where('is_active', true)->where('category_id', $product->category_id)->whereKeyNot($product->id)->take(4)->get();
        return view('shop.product', compact('product', 'related'));
    }

    public function contact() { return view('shop.contact'); }
}
