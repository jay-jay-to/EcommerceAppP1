<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
{
    $products = Product::latest()->paginate(10);
    return view('products.index', compact('products'));
}

// Show the "create new product" form
public function create()
{
    $categories = Category::all(); // Get all categories
    return view('products.create', compact('categories'));
}


// Store the new product in the database
public function store(Request $request)
{
    // 1. Validate the request
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
    ]);

    // 2. Create and save the product
    Product::create($request->all());

    // 3. Redirect back with a success message
    return redirect()->route('products.index')
                     ->with('success', 'Product created successfully.');
}

}
