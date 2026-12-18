<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\StorefrontCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->q.'%'))->latest()->paginate(12)->withQueryString();
        return view('admin.products.index', compact('products'));
    }
    public function create() { return view('admin.products.form', ['product' => new Product(), 'categories' => Category::orderBy('name')->get()]); }
    public function store(Request $request) { return $this->save($request, new Product()); }
    public function edit(Product $product) { $product->load('images'); return view('admin.products.form', compact('product') + ['categories' => Category::orderBy('name')->get()]); }
    public function update(Request $request, Product $product) { return $this->save($request, $product); }
    public function destroy(Product $product)
    {
        $paths = $product->images()->pluck('image_path')->push($product->image_path)->filter()->all();
        if ($paths) Storage::disk('r2')->delete($paths);
        $product->delete();
        StorefrontCache::forgetProducts();
        StorefrontCache::forgetCategories();
        return to_route('admin.products.index')->with('success', 'Product removed.');
    }
    private function save(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'], 'category_id' => ['required', 'exists:categories,id'], 'sku' => ['nullable', 'string', 'max:80', 'unique:products,sku,'.$product->id],
            'description' => ['nullable', 'string', 'max:5000'], 'price' => ['required', 'numeric', 'min:0'], 'compare_at_price' => ['nullable', 'numeric', 'gte:price'],
            'stock' => ['required', 'integer', 'min:0'],
            'images' => ['nullable', 'array', 'max:12'], 'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'delete_images' => ['nullable', 'array'], 'delete_images.*' => ['integer'],
            'remove_image' => ['nullable', 'boolean'], 'is_featured' => ['nullable', 'boolean'], 'is_active' => ['nullable', 'boolean'],
        ]);
        unset($data['images'], $data['delete_images'], $data['remove_image']);
        $data['slug'] = Str::slug($data['name']);
        $data['is_featured'] = $request->boolean('is_featured'); $data['is_active'] = $request->boolean('is_active');
        $product->fill($data)->save();

        $disk = Storage::disk('r2');
        if ($request->boolean('remove_image') && $product->image_path) {
            $disk->delete($product->image_path);
            $product->image_path = null;
            $product->image_url = null;
            $product->save();
        }

        $removeIds = collect($request->input('delete_images', []))->map(fn ($id) => (int) $id)->all();
        if ($removeIds) {
            $imagesToRemove = $product->images()->whereIn('id', $removeIds)->get();
            $disk->delete($imagesToRemove->pluck('image_path')->all());
            $product->images()->whereIn('id', $imagesToRemove->modelKeys())->delete();
        }

        if (! $product->image_path && ! $product->image_url && ($first = $product->images()->first())) {
            $product->image_path = $first->image_path;
            $product->save();
            $first->delete();
        }

        foreach ($request->file('images', []) as $image) {
            $path = $image->store('products', 'r2');
            if (! $path) return back()->withErrors(['images' => 'One or more images could not be saved to Cloudflare R2. Please try again.'])->withInput();

            if (! $product->image_path) {
                $product->image_path = $path;
                $product->image_url = null;
                $product->save();
            } else {
                $product->images()->create(['image_path' => $path, 'sort_order' => (int) $product->images()->max('sort_order') + 1]);
            }
        }

        StorefrontCache::forgetProducts();
        StorefrontCache::forgetCategories();

        return to_route('admin.products.index')->with('success', 'Product saved.');
    }
}
