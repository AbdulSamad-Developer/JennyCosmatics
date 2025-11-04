<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends AdminBaseController

{public function __construct()
    {
        $this->middleware('auth');

    }
    private function checkAdmin()
    {
        if (Auth::user()->email !== 'admin@jennycosmetics.com') {
            abort(403, 'Unauthorized access.');
        }
    }
    public function index()
    {
        return view('admin.dashboard');
    }

    public function categories()
    {
        $categories = Category::all();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image'
        ]);

        $imagePath = null;
        if($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
        }

        Category::create([
            'name' => $request->name,
            'description' => $request->description,
            'image' => $imagePath
        ]);

        return redirect()->back()->with('success', 'Category added successfully!');
    }

    public function destroyCategory($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully!');
    }

    public function products()
    {
        $products = Product::with('category')->get();
        $categories = Category::all();
        return view('admin.products', compact('products', 'categories'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image'
        ]);

        $imagePath = null;
        if($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
            'image' => $imagePath
        ]);

        return redirect()->back()->with('success', 'Product added successfully!');
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image'
        ]);

        $imagePath = $product->image;
        if($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
            'image' => $imagePath
        ]);

        return redirect()->back()->with('success', 'Product updated successfully!');
    }
    // Existing code ke saath ye functions add/update karein
        public function topProducts()
        {
            $topProducts = DB::table('order_items')
                ->select('product_id', 'products.name', 'products.price', DB::raw('SUM(quantity) as total_sold'))
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->groupBy('product_id', 'products.name', 'products.price')
                ->orderByDesc('total_sold')
                ->limit(10)
                ->get();

            return view('admin.reports.top-products', compact('topProducts'));
        }

        public function topCustomers()
        {
            $topCustomers = DB::table('orders')
                ->select('user_id', 'users.name', DB::raw('SUM(total_amount) as total_spent'))
                ->join('users', 'orders.user_id', '=', 'users.id')
                ->groupBy('user_id', 'users.name')
                ->orderByDesc('total_spent')
                ->limit(10)
                ->get();

            return view('admin.reports.top-customers', compact('topCustomers'));
        }

    public function destroyProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->back()->with('success', 'Product deleted successfully!');
    }
    
    public function backup()
    {
        // Simple backup functionality - in production you would use a package like spatie/laravel-backup
        return redirect()->back()->with('success', 'Backup functionality would be implemented here.');
    }
    
}
