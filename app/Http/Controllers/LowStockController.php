<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\LowStock;
use Illuminate\Http\Request;

class LowStockController extends Controller
{
    /**
     * Display a listing of low stock products with pagination.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Get products that are below their stock level
        $lowStockProducts = Product::with('lowStock')
            ->whereHas('lowStock', function($query) {
                $query->whereRaw('products.quantity < low_stock.threshold_quantity');
            })
            ->orderBy('quantity', 'asc')
            ->paginate(20); // Add pagination with 10 items per page
            
        // Count out of stock products
        $outOfStockCount = Product::where('quantity', 0)->count();
        
        // Count low stock products (not out of stock)
        $lowStockCount = Product::whereHas('lowStock', function($query) {
                $query->whereRaw('products.quantity < low_stock.threshold_quantity');
            })
            ->where('quantity', '>', 0)
            ->count();
        
        return view('admin.low-stock.index', compact('lowStockProducts', 'outOfStockCount', 'lowStockCount'));
    }
} 