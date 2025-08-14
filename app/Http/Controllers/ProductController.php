<?php

namespace App\Http\Controllers;

use App\Models\Product; // <-- Import the Product model
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of all products (Homepage).
     */
    public function index()
    {
        // Fetch all products from the database
        $products = Product::latest()->get(); // 'latest()' orders them by creation date

        // Return the view and pass the products data to it
        return view('products.index', ['products' => $products]);
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        // Laravel's Route Model Binding automatically finds the product by its ID.
        // The $product variable is already the Product object we need.
        return view('products.show', ['product' => $product]);
    }

    /**
     * Display products by category.
     */
    public function showByCategory($category)
    {
        // Validate that the category is either 'men' or 'women' to be safe
        if (!in_array($category, ['men', 'women'])) {
            abort(404); // Show a 404 Not Found page if category is invalid
        }

        // Fetch products that match the given category
        $products = Product::where('category', $category)->latest()->get();

        // Return the view and pass the products and category name
        return view('products.category', [
            'products' => $products,
            'category' => $category
        ]);
    }
}
