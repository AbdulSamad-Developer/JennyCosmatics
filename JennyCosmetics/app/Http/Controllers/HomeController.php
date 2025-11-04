<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        // Check if categories table exists
        try {
            $categories = Category::with('products')->get();
            $featuredProducts = Product::inRandomOrder()->limit(15)->get();
        } catch (\Exception $e) {
            // If tables don't exist yet, use empty arrays
            $categories = [];
            $featuredProducts = [];
        }

        return view('home', compact('categories', 'featuredProducts'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');

        try {
            $products = Product::where('name', 'like', "%$query%")->get();
        } catch (\Exception $e) {
            $products = [];
        }

        return view('search', compact('products', 'query'));
    }
}