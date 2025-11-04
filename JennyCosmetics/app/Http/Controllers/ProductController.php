<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function byCategory($categoryId)
    {
        $category = Category::with('products')->findOrFail($categoryId);
        return view('products.by_category', compact('category'));
    }
}