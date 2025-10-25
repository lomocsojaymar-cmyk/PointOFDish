<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Order::with(['product', 'customer']);
        
        // Apply search filter if search parameter exists
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $search = '%' . $searchTerm . '%'; // Add wildcards for partial matching
            
            $query->where(function($q) use ($search) {
                // Search in products - only by name
                $q->whereHas('product', function($query) use ($search) {
                    $query->where('name', 'like', $search);
                });
                
                // Search in customers - by name or phone number
                $q->orWhereHas('customer', function($query) use ($search) {
                    $query->where('name', 'like', $search)
                          ->orWhere('phone_number', 'like', $search);
                });
            });
        }
        
        $orders = $query->latest()->get();
        $products = Product::where('quantity', '>', 0)->get();
        
        return view('admin.orders', compact('orders', 'products'));
    }
    
    /**
     .
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'products' => 'required|array',
            'products.*' => 'exists:products,id',
            'quantities' => 'required|array',
            'quantities.*' => 'integer|min:1',
            'customer_name' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:20',
        ]);
        
        // Start a database transaction
        DB::beginTransaction();
        
        try {
            $createdOrders = [];
            
            // Create customer if information is provided
            $customerId = null;
            if ($request->filled('customer_name') && $request->filled('phone_number')) {
                $customer = Customer::create([
                    'name' => $request->customer_name,
                    'phone_number' => $request->phone_number,
                ]);
                $customerId = $customer->id;
            }
            
            // Process each selected product
            foreach ($request->products as $productId) {
                $product = Product::findOrFail($productId);
                $quantity = $request->quantities[$productId];
                
                // Check if requested quantity is available
                if ($quantity > $product->quantity) {
                    throw new \Exception("Not enough stock for {$product->name}. Only {$product->quantity} available.");
                }
                
                // Create the order
                $order = Order::create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                    'total_amount' => $product->price * $quantity,
                    'status' => 'completed',
                    'customer_id' => $customerId,
                ]);
                
                // Update product quantity
                $product->decrement('quantity', $quantity);
                
                $createdOrders[] = $order;
            }
            
            // Commit the transaction
            DB::commit();
            
            return redirect()->route('admin.orders')->with('success', 'Order created successfully!');
            
        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();
            
            return redirect()->back()->with('error', 'Error creating order: ' . $e->getMessage());
        }
    }
    
    /**
     * Show confirmation page for deleting an order.
     *
     * @param  int  $id
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function confirmDelete($id)
    {
        $order = Order::with(['product', 'customer'])->findOrFail($id);
        return view('admin.confirm-delete-order', compact('order'));
    }
    
    /**
     * Delete the specified order from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete($id)
    {
        $order = Order::with('product')->findOrFail($id);
        
        // Start a database transaction
        DB::beginTransaction();
        
        try {
            // Restore product quantity if product exists
            if ($order->product && $order->product_id) {
                $product = $order->product;
                $product->increment('quantity', $order->quantity);
            }
            
            // Delete the order
            $order->delete();
            
            // Commit the transaction
            //order Delete
            DB::commit();
            
            return redirect()->route('admin.orders')->with('success', 'Order deleted successfully!');
            
        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();
            
            return redirect()->back()->with('error', 'Error deleting order: ' . $e->getMessage());
        }
    }
}