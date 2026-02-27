<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $query->where('name','like','%'.$request->search.'%');
        }

        if ($request->filled('category')) {
            $query->where('category_id',$request->category);
        }

        $categories = Category::all();
        $products = $query->paginate(12);
        return view('products.index', compact('products','categories'));
    }

    public function show(Product $product)
    {
        // Always load fresh review data
        $product->load(['reviews' => function ($query) {
            $query->with('user')->orderBy('created_at', 'desc');
        }, 'images']);
        
        return view('products.show', compact('product'));
    }
}
