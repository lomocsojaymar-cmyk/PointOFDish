<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductLog;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Facades\Schema;

class ProductLogController extends Controller
{
    /**
     * Display the product logs.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            // Check if table exists before querying
            if (Schema::hasTable('product_logs')) {
                $logs = DB::table('product_logs')
                    ->orderBy('created_at', 'desc')
                    ->paginate(15);
            } else {
                $logs = collect(); // Empty collection if table doesn't exist
            }
            
            return view('admin.product-logs', compact('logs'));
        } catch (Exception $e) {
            // Log the error and return an empty collection
            \Log::error('Error retrieving product logs: ' . $e->getMessage());
            $logs = collect();
            return view('admin.product-logs', compact('logs'))->with('error', 'There was an error retrieving the product logs');
        }
    }
}
