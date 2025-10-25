<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\CompletedOrder;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{
    public function dashboard()
    {
        // Change to get total sales (all time)
        $totalSales = CompletedOrder::sum('total_amount');
            
        $todaysOrders = CompletedOrder::with(['product' => function($query) {
                // Include soft deleted products to avoid null references
                $query->withTrashed();
            }])
            ->whereDate('created_at', today())
            ->orderBy('created_at', 'desc')
            ->paginate(10); // Added pagination with 10 items per page
            
        return view('cashier.dashboard', compact('totalSales', 'todaysOrders'));
    }

    public function pos(Request $request)
    {
        $query = Product::query();
        
        // Filter by category if selected
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }
        
        $products = $query->paginate(12); // Change from get() to paginate()
        $categories = Product::distinct('category')->pluck('category');
        $recentOrders = Order::with(['product' => function($query) {
                            // Include soft deleted products
                            $query->withTrashed();
                        }, 'customer'])
                            ->orderBy('created_at', 'desc')
                            ->paginate(10);
        
        return view('cashier.pos', compact('products', 'recentOrders', 'categories'));
    }

    /**
     * Process payment using stored procedure
     */
    public function processPayment(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.order_id' => 'nullable|exists:orders,id',
            'received_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
        ]);

        try {
            DB::beginTransaction();
            
            $processedOrders = [];
            $totalAmount = 0;
            
            // Process each item
            foreach ($request->items as $item) {
                // Get product details
                $product = Product::findOrFail($item['product_id']);
                
                // Check if enough stock is available
                if ($product->quantity < $item['quantity']) {
                    return response()->json([
                        'success' => false,
                        'message' => "Not enough stock for {$product->name}. Only {$product->quantity} available."
                    ]);
                }
                
                // Calculate total amount
                $itemTotal = $product->price * $item['quantity'];
                $totalAmount += $itemTotal;
                
                // Get customer ID if provided
                $customerId = !empty($item['customer_id']) ? $item['customer_id'] : null;

                // If an existing order ID is provided, move it to completed_orders table
                if (!empty($item['order_id'])) {
                    $order = Order::find($item['order_id']);
                    if ($order) {
                        // Create a completed order record
                        $completedOrder = CompletedOrder::create([
                            'product_id' => $order->product_id,
                            'customer_id' => $order->customer_id,
                            'quantity' => $order->quantity,
                            'price' => $order->price,
                            'total_amount' => $order->total_amount,
                            'payment_method' => $request->payment_method,
                            'received_amount' => $request->received_amount,
                            'change_amount' => $request->received_amount - $totalAmount
                        ]);
                        
                        // Delete the original order
                        $order->delete();
                        
                        $processedOrders[] = $completedOrder->id;
                        continue; // Skip to next item since we moved the order to completed
                    }
                }
                
                // If no existing order or order not found, create a new completed order
                $completedOrder = CompletedOrder::create([
                    'product_id' => $product->id,
                    'customer_id' => $customerId,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'total_amount' => $itemTotal,
                    'payment_method' => $request->payment_method,
                    'received_amount' => $request->received_amount,
                    'change_amount' => $request->received_amount - $totalAmount
                ]);
                
                // Update product quantity
                $product->decrement('quantity', $item['quantity']);
                
                $processedOrders[] = $completedOrder->id;
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Order processed successfully',
                'order_ids' => $processedOrders,
                'total_amount' => $totalAmount
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Error processing order: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get products using stored procedure
     */
    public function getProducts(Request $request)
    {
        // Get category from query parameter instead of route parameter
        $category = $request->query('category', 'all');
        $minQuantity = 1; // Only show products with at least 1 item in stock
        
        // Use the stored procedure to get products
        $products = DB::select('CALL get_available_products(?, ?)', [$category, $minQuantity]);
        $categories = Product::distinct('category')->pluck('category');
        
        return view('cashier.product_list', compact('products', 'categories', 'category'));
    }

    /**
     * Get customer purchase history using stored procedure
     */
    public function customerHistory($customerId)
    {
        $customer = Customer::find($customerId);
        
        if (!$customer) {
            return redirect()->route('cashier.pos')
                ->with('error', 'Customer not found');
        }
        
        // Since stored procedures can return multiple result sets, we need to handle this differently
        // First result set: Customer summary
        $summary = DB::select('SELECT 
            c.id, c.name, c.phone_number,
            COUNT(o.id) as total_orders,
            COALESCE(SUM(o.total_amount), 0) as total_spent,
            MAX(o.created_at) as last_order_date
        FROM customers c
        LEFT JOIN orders o ON c.id = o.customer_id
        WHERE c.id = ?
        GROUP BY c.id, c.name, c.phone_number', [$customerId]);
        
        // Second result set: Customer order details
        $orderDetails = DB::select('SELECT 
            o.id as order_id,
            p.name as product_name,
            o.quantity,
            o.price,
            o.total_amount,
            o.payment_method,
            o.created_at as order_date
        FROM orders o
        JOIN products p ON o.product_id = p.id
        WHERE o.customer_id = ?
        ORDER BY o.created_at DESC', [$customerId]);
        
        // Third result set: Most purchased products
        $popularProducts = DB::select('SELECT 
            p.name as product_name,
            SUM(o.quantity) as total_quantity,
            COUNT(o.id) as order_count,
            SUM(o.total_amount) as total_spent
        FROM orders o
        JOIN products p ON o.product_id = p.id
        WHERE o.customer_id = ?
        GROUP BY p.name
        ORDER BY total_quantity DESC
        LIMIT 5', [$customerId]);
        
        return view('cashier.customer_history', compact('customer', 'summary', 'orderDetails', 'popularProducts'));
    }
}