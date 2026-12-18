<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\StorefrontCache;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index() { $categories = Category::withCount('products')->orderBy('name')->get(); return view('admin.categories.index', compact('categories')); }
    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100', 'unique:categories,name'], 'icon' => ['nullable', 'string', 'max:12']]);
        Category::create([...$data, 'slug' => Str::slug($data['name']), 'is_active' => true]);
        StorefrontCache::forgetCategories();
        StorefrontCache::forgetProducts();
        return back()->with('success', 'Category added.');
    }
    public function update(Request $request, Category $category)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100', 'unique:categories,name,'.$category->id], 'icon' => ['nullable', 'string', 'max:12']]);
        $category->update([...$data, 'slug' => Str::slug($data['name']), 'is_active' => $request->boolean('is_active')]);
        StorefrontCache::forgetCategories();
        StorefrontCache::forgetProducts();
        return back()->with('success', 'Category updated.');
    }
    public function destroy(Category $category) { if ($category->products()->exists()) return back()->withErrors(['category' => 'Move or remove its products before deleting this category.']); $category->delete(); StorefrontCache::forgetCategories(); return back()->with('success', 'Category removed.'); }
}
