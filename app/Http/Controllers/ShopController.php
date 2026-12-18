<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Support\StorefrontCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class ShopController extends Controller
{
    public function suggestions(Request $request)
    {
        $search = $request->query('q');
        $search = is_string($search) ? trim($search) : '';

        if (mb_strlen($search) < 2 || mb_strlen($search) > 80) {
            return response()->json([]);
        }

        $term = '%'.$search.'%';
        $suggestions = Product::with('category:id,name')
            ->where('is_active', true)
            ->where(fn ($query) => $query
                ->where('name', 'like', $term)
                ->orWhere('sku', 'like', $term)
                ->orWhere('description', 'like', $term))
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->limit(6)
            ->get(['id', 'category_id', 'name', 'slug', 'price', 'image_path', 'image_url'])
            ->map(fn (Product $product) => [
                'name' => $product->name,
                'category' => $product->category?->name,
                'price' => number_format((float) $product->price, 0),
                'currency' => config('shop.currency'),
                'image' => $product->image_src,
                'url' => route('shop.products.show', $product),
            ]);

        return response()->json($suggestions);
    }

    public function index(Request $request)
    {
        $query = $request->query('q');
        $search = is_string($query) ? mb_substr(trim($query), 0, 80) : '';
        $categoryQuery = $request->query('category');
        $categorySlug = is_string($categoryQuery) ? mb_substr(trim($categoryQuery), 0, 100) : '';
        $request->query->set('q', $search);
        $request->query->set('category', $categorySlug);

        $categories = Cache::remember(StorefrontCache::ACTIVE_CATEGORIES, 300, fn () => Category::where('is_active', true)->withCount(['products' => fn ($q) => $q->where('is_active', true)])->orderBy('name')->get());
        $products = Product::with(['category', 'images'])->where('is_active', true)
            ->when($categorySlug !== '', fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->when($search !== '', fn ($q) => $q->where(fn ($s) => $s->where('name', 'like', '%'.$search.'%')->orWhere('description', 'like', '%'.$search.'%')))
            ->latest()->paginate(12)->withQueryString();
        $featured = Cache::remember(StorefrontCache::FEATURED_PRODUCTS, 60, fn () => Product::with(['category', 'images'])->where('is_active', true)->where('is_featured', true)->latest('updated_at')->get());
        $heroBackgroundImage = Cache::remember(StorefrontCache::HERO_BACKGROUND, 300, function () {
            $path = StoreSetting::query()->whereKey('hero_background')->value('value');

            return $path ? Storage::disk('r2')->url($path) : '';
        });
        $heroBackgroundImage = $heroBackgroundImage ?: null;
        return view('shop.home', compact('categories', 'products', 'featured', 'heroBackgroundImage'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->load(['category', 'images']);
        $related = Product::with('category')->where('is_active', true)->where('category_id', $product->category_id)->whereKeyNot($product->id)->take(4)->get();
        return view('shop.product', compact('product', 'related'));
    }

    public function related(Product $product)
    {
        abort_unless($product->is_active, 404);

        if (! $product->category_id) {
            return response()->json([]);
        }

        $related = Cache::remember('storefront:related-products:'.$product->id, 60, fn () => Product::with(['category', 'images'])
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->latest('updated_at')
            ->limit(8)
            ->get()
            ->map(fn (Product $item) => [
                'name' => $item->name,
                'category' => $item->category?->name ?? 'BEK24Store',
                'price' => number_format((float) $item->price, 0),
                'currency' => config('shop.currency'),
                'description' => $item->description ?: 'Message our team for details, availability, and help choosing the right fit.',
                'stock' => $item->stock > 0 ? 'Available now' : 'Ask us about availability',
                'image' => $item->image_src,
                'images' => $item->images->map(fn ($image) => $image->image_src)->filter()->prepend($item->image_src)->filter()->unique(fn ($image) => $image)->values(),
                'related_url' => route('shop.products.related', $item),
                'whatsapp' => 'https://wa.me/'.config('shop.whatsapp_number').'?text='.urlencode('Hello BEK24Store, I am interested in '.$item->name.'. Is it available?'),
            ]));

        return response()->json($related);
    }

    public function contact() { return view('shop.contact'); }
}
