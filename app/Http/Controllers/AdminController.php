<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Customer;
use App\Models\CompletedOrder;
use App\Models\LowStock;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Show the admin dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function dashboard()
    {
        // Get total orders
        $totalOrders = CompletedOrder::count();
        
        // Calculate total revenue from completed orders
        $totalRevenue = CompletedOrder::sum('total_amount');
        
        // Get total products
        $totalProducts = Product::count();
        
        // Get total users
        $totalUsers = User::count();
        
        // Get recent orders
        $recentOrders = CompletedOrder::with(['product'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // Get low stock products using the new relationship
        $lowStockProducts = Product::with('lowStock')
            ->whereHas('lowStock', function($query) {
                $query->whereRaw('products.quantity < low_stock.threshold_quantity');
            })
            ->orderBy('quantity', 'asc')
            ->get();
        
        return view('admin.dashboard', compact(
            'totalOrders',
            'totalRevenue',
            'totalProducts',
            'totalUsers',
            'recentOrders',
            'lowStockProducts'
        ));
    }
    
    /**
     * Show the user management page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function users()
    {
        $users = DB::table('users_view')->get();
        return view('admin.useradmin', compact('users'));
    }
    
    /**
     * Store a new user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,cashier',
        ]);
        
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
        
        // Clear any cached dashboard data
        cache()->forget('dashboard_stats');
        
        return redirect()->route('admin.users')->with('success', 'User created successfully!');
    }
    
    /**
     * Update the specified user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$id,
            'role' => 'required|in:admin,cashier',
        ];
        
        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8|confirmed';
        }
        
        $request->validate($rules);
        
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        
        $user->save();
        
        // Clear any cached dashboard data
        cache()->forget('dashboard_stats');
        
        return redirect()->route('admin.users')->with('success', 'User updated successfully!');
    }
    
    /**
     * Remove the specified user.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users')->with('error', 'You cannot delete your own account!');
        }
        
        $user->delete();
        
        // Clear any cached dashboard data
        cache()->forget('dashboard_stats');
        
        return redirect()->route('admin.users')->with('success', 'User deleted successfully!');
    }

    /**
     * Show the product management page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function products(Request $request)
    {
        $categories = ['breakfast', 'lunch', 'dinner', 'appetizer'];
        $selectedCategory = $request->query('category', 'all');
        
        if ($selectedCategory != 'all') {
            $products = Product::where('category', $selectedCategory)->get();
        } else {
            $products = Product::all();
        }
        
        return view('admin.products', compact('products', 'categories', 'selectedCategory'));
    }

    /**
     * Store a new product.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|in:breakfast,lunch,dinner,appetizer',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        $product = new Product();
        $product->name = $request->name;
        $product->category = $request->category;
        $product->price = $request->price;
        $product->quantity = $request->quantity;
        
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('images/products'), $imageName);
            $product->image = 'images/products/' . $imageName;
        }
        
        $product->save();
        
        // Clear any cached dashboard data
        cache()->forget('dashboard_stats');
        
        return redirect()->route('admin.products')->with('success', 'Product created successfully!');
    }

    /**
     * Show the form for editing a product.
     *
     * @param  int  $id
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function editProduct($id)
    {
        $product = Product::findOrFail($id);
        $categories = ['breakfast', 'lunch', 'dinner', 'appetizer'];
        
        return view('admin.edit-product', compact('product', 'categories'));
    }

    /**
     * Update the specified product.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|in:breakfast,lunch,dinner,appetizer',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        // Check if anything has actually changed before saving
        $hasChanges = false;
        
        if ($product->name != $request->name) {
            $product->name = $request->name;
            $hasChanges = true;
        }
        
        if ($product->category != $request->category) {
            $product->category = $request->category;
            $hasChanges = true;
        }
        
        if ($product->price != $request->price) {
            $product->price = $request->price;
            $hasChanges = true;
        }
        
        if ($product->quantity != $request->quantity) {
            $product->quantity = $request->quantity;
            $hasChanges = true;
        }
        
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }
            
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('images/products'), $imageName);
            $product->image = 'images/products/' . $imageName;
            $hasChanges = true;
        }
        
        if ($hasChanges) {
            $product->save();
        }
        
        // Clear any cached dashboard data
        cache()->forget('dashboard_stats');
        
        return redirect()->route('admin.products')->with('success', 'Product updated successfully!');
    }

    /**
     * Show confirmation page for deleting a product.
     *
     * @param  int  $id
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function confirmDeleteProduct($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.confirm-delete-product', compact('product'));
    }

    /**
     * Remove the specified product.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        
        // Delete image if exists
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }
        
        // Use soft delete instead of force delete to maintain foreign key constraints
        $product->delete();
        
        // Clear any cached dashboard data
        cache()->forget('dashboard_stats');
        
        return redirect()->route('admin.products')->with('success', 'Product deleted successfully!');
    }
    
    /**
     * Show the order management page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function orders()
    {
        $orders = Order::with('product')->latest()->get();
        $products = Product::where('quantity', '>', 0)->get();
        
        return view('admin.orders', compact('orders', 'products'));
    }
    
    /**
     * Store a new order.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeOrder(Request $request)
    {
        // Validate the request
        $request->validate([
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'total_amount' => 'required|numeric|min:0',
        ]);
    
        // Create the order
        $order = new Order();
        $order->user_id = auth()->id();
        $order->total_amount = $request->total_amount;
        $order->status = 'pending';
        $order->save();
    
        // Attach products to the order
        foreach ($request->products as $product) {
            $order->products()->attach($product['id'], [
                'quantity' => $product['quantity'],
                'price' => Product::find($product['id'])->price,
            ]);
        }
    
        // Store the order ID in session and set flag to show customer modal
        return redirect()->route('admin.orders')
            ->with('success', 'Order created successfully!')
            ->with('show_customer_modal', true)
            ->with('last_order_id', $order->id);
    }
    
    /**
     * Store customer information for an order.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeCustomer(Request $request)
    {
        // Validate the request
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'age' => 'nullable|integer|min:1|max:120',
        ]);
    
        // Create or update the customer
        $customer = new Customer();
        $customer->name = $request->name;
        $customer->phone_number = $request->phone_number;
        $customer->age = $request->age;
        $customer->save();
    
        // Associate the customer with the order
        $order = Order::find($request->order_id);
        $order->customer_id = $customer->id;
        $order->save();
    
        return redirect()->route('admin.orders')
            ->with('success', 'Customer information saved successfully!');
    }
    
    /**
     * Show confirmation page for deleting an order.
     *
     * @param  int  $id
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function confirmDeleteOrder($id)
    {
        $order = Order::with(['product', 'customer'])->findOrFail($id);
        return view('admin.confirm-delete-order', compact('order'));
    }
    
    /**
     * Delete an order.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function deleteOrder($id)
    {
        $order = Order::with('product')->findOrFail($id);
        
        try {
            // Start a database transaction
            DB::beginTransaction();
            
            // Restore product quantity if product exists
            if ($order->product) {
                $product = $order->product;
                $product->quantity += $order->quantity;
                $product->save();
            }
            
            // Delete the order
            $order->delete();
            
            // Commit the transaction
            DB::commit();
            
            // Clear any cached dashboard data
            cache()->forget('dashboard_stats');
            
            return redirect()->route('admin.orders')->with('success', 'Order deleted and product quantity restored!');
        } catch (\Exception $e) {
            // Something went wrong, rollback the transaction
            DB::rollBack();
            
            return redirect()->route('admin.orders')->with('error', 'Error deleting order: ' . $e->getMessage());
        }
    }
}
