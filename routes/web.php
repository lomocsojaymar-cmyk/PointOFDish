<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\LowStockController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

// Admin routes
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // User management routes
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    
    // Low Stock management routes
    Route::get('/low-stock', [LowStockController::class, 'index'])->name('admin.low-stock.index');
    
    // Product management routes
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
    Route::get('/products/{id}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::get('/products/{id}/confirm-delete', [AdminController::class, 'confirmDeleteProduct'])->name('admin.products.confirm-delete');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
    Route::get('/product-logs', [App\Http\Controllers\Admin\ProductLogController::class, 'index'])->name('admin.product.logs');
    
    // Order routes using OrderController with search functionality
    Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('admin.orders');
    Route::get('/orders/{id}/confirm-delete', [App\Http\Controllers\Admin\OrderController::class, 'confirmDelete'])->name('admin.orders.confirm-delete');
    Route::post('/orders', [App\Http\Controllers\Admin\OrderController::class, 'store'])->name('admin.orders.store');
    Route::delete('/orders/{id}', [App\Http\Controllers\Admin\OrderController::class, 'delete'])->name('admin.orders.delete');
    
    // Customer management route
    Route::post('/customers', [AdminController::class, 'storeCustomer'])->name('admin.customers.store');
    
    // Customer management with CustomerController
    Route::get('/customers', [App\Http\Controllers\Admin\CustomerController::class, 'index'])->name('admin.customers');
    Route::get('/customers/{id}', [App\Http\Controllers\Admin\CustomerController::class, 'show'])->name('admin.customers.show');
    Route::get('/customers/{id}/confirm-delete', [App\Http\Controllers\Admin\CustomerController::class, 'confirmDelete'])->name('admin.customers.confirm-delete');
    Route::delete('/customers/{id}', [App\Http\Controllers\Admin\CustomerController::class, 'destroy'])->name('admin.customers.delete');
});

// Cashier routes
Route::prefix('cashier')->middleware(['auth', 'role:cashier'])->group(function () {
    Route::get('/dashboard', [CashierController::class, 'dashboard'])->name('cashier.dashboard');
    Route::get('/pos', [CashierController::class, 'pos'])->name('cashier.pos');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/order/process-payment', [CashierController::class, 'processPayment'])->name('order.process-payment');
    
    // Standard routes for product and customer functionality
    Route::get('/products', [CashierController::class, 'getProducts'])->name('cashier.products');
    Route::get('/customer/{id}/history', [CashierController::class, 'customerHistory'])->name('cashier.customer.history');
});

// Admin Order Routes
// Route::middleware(['auth', 'role:admin'])->group(function () {
//     // Order management with specialized OrderController
//     Route::post('/admin/orders', [App\Http\Controllers\Admin\OrderController::class, 'store'])->name('admin.orders.store');
//     Route::get('/admin/orders/{id}/confirm-delete', [App\Http\Controllers\Admin\OrderController::class, 'confirmDelete'])->name('admin.orders.confirm-delete');
//     Route::delete('/admin/orders/{id}', [App\Http\Controllers\Admin\OrderController::class, 'delete'])->name('admin.orders.delete');
// });



Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::post('/orders/payment', [OrderController::class, 'processPayment'])->name('orders.payment');
