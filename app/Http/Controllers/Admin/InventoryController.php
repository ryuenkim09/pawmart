<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Display low stock products.
     */
    public function lowStock()
    {
        $products = Product::whereRaw('stock <= low_stock_threshold')
            ->orderBy('stock', 'asc')
            ->paginate(20);
        
        $lowStockCount = Product::whereRaw('stock <= low_stock_threshold')->count();
        $outOfStockCount = Product::where('stock', 0)->count();
        $criticalCount = Product::whereRaw('stock <= 2')->count();

        return view('admin.inventory.low-stock', compact('products', 'lowStockCount', 'outOfStockCount', 'criticalCount'));
    }

    /**
     * Update low stock threshold for a product.
     */
    public function updateThreshold(Request $request, Product $product)
    {
        $data = $request->validate([
            'low_stock_threshold' => 'required|integer|min:1|max:100',
        ]);

        $product->update($data);

        return back()->with('status', 'Stock threshold updated successfully.');
    }
}
