<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\CustomerView;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers with their order information.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = CustomerView::query();
        
        // Apply search filter if search parameter exists
        if ($request->has('search') && !empty($request->search)) {
            $search = '%' . $request->search . '%';
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', $search)
                  ->orWhere('phone_number', 'like', $search);
            });
        }
        
        // Get customers from the view
        $customers = $query->orderBy('last_order_date', 'desc')->get();
        
        return view('admin.customers', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'age' => 'nullable|integer|min:1|max:120',
        ]);
        
        // Create the customer
        $customer = Customer::create([
            'name' => $validated['name'],
            'phone_number' => $validated['phone_number'],
            'age' => $validated['age'],
        ]);
        
        // Associate customer with the order
        $order = Order::find($validated['order_id']);
        $order->update(['customer_id' => $customer->id]);
        
        // Clear the session variable
        session()->forget('last_order_id');
        
        return redirect()->route('admin.orders')
            ->with('success', 'Customer information saved successfully.');
    }
    
    /**
     * Display the specified customer with their order history.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // Get customer view data
        $customerView = CustomerView::findOrFail($id);
        
        // Get the actual customer with their orders
        $customer = Customer::with(['orders' => function($query) {
            $query->with('product')->latest();
        }])->findOrFail($id);
        
        // Get most purchased products
        $mostPurchasedProducts = DB::table('orders')
            ->join('products', 'orders.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(orders.quantity) as total_quantity'))
            ->where('orders.customer_id', $id)
            ->groupBy('products.name')
            ->orderByDesc('total_quantity')
            ->limit(5)
            ->get();
            
        return view('admin.customer-details', compact(
            'customer',
            'customerView',
            'mostPurchasedProducts'
        ));
    }

    /**
     * Show confirmation before deleting a customer.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function confirmDelete($id)
    {
        $customer = Customer::findOrFail($id);
        return view('admin.confirm-delete-customer', compact('customer'));
    }

    /**
     * Soft delete the customer from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();
        
        return redirect()->route('admin.customers')
            ->with('success', 'Customer was successfully deleted.');
    }
}