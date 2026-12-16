<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = ['products' => Product::count(), 'active' => Product::where('is_active', true)->count(), 'categories' => Category::count(), 'low_stock' => Product::where('stock', '<=', 5)->count()];
        $products = Product::with('category')->latest()->take(6)->get();
        return view('admin.dashboard', compact('stats', 'products'));
    }
}
