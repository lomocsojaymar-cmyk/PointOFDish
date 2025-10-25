<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\CompletedOrder;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Display recent orders
    public function index()
    {
        $recentOrders = Order::with('product', 'customer')
            ->latest()
            ->take(10)
            ->get();

        return view('orders.index', compact('recentOrders'));
    }

    // Process payment (example for cash payment)
    public function processPayment(Request $request)
    {
        $request->validate([
            'received_amount' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash'
        ]);

        $receivedAmount = $request->input('received_amount');
        $totalAmount = $request->input('total_amount');
        $changeAmount = $receivedAmount - $totalAmount;
        $items = $request->input('items');

        // Begin transaction
        DB::beginTransaction();
        try {
            foreach ($items as $item) {
                // Get product and check quantity
                $product = Product::findOrFail($item['product_id']);
                if ($product->quantity < $item['quantity']) {
                    throw new \Exception('Not enough quantity for product: ' . $product->name);
                }

                // Update product quantity
                $product->quantity -= $item['quantity'];
                $product->save();

                // Create completed order record
                CompletedOrder::create([
                    'product_id' => $item['product_id'],
                    'customer_id' => null, // For walk-in customers
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total_amount' => $item['price'] * $item['quantity'],
                    'payment_method' => $request->input('payment_method'),
                    'received_amount' => $receivedAmount,
                    'change_amount' => $changeAmount
                ]);
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'change' => number_format($changeAmount, 2),
                'message' => 'Payment processed successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
