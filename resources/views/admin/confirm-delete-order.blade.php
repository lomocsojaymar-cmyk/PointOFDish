@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <h2 class="mb-0"><i class="fas fa-trash me-2"></i>Delete Order</h2>
                    <a href="{{ route('admin.orders') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Orders
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="text-center mb-4">
                <div class="alert alert-danger">
                    <h4><i class="fas fa-exclamation-triangle me-2"></i>Confirm Order Deletion</h4>
                    <p>Are you sure you want to delete Order #{{ $order->id }}?</p>
                    <p class="mb-0">This action cannot be undone. Product quantity will be restored.</p>
                </div>
            </div>
            
            <div class="row align-items-center mb-4">
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2 mb-3">Order Details</h5>
                    <p><strong>Order ID:</strong> #{{ $order->id }}</p>
                    <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y h:i A') }}</p>
                    <p><strong>Total Amount:</strong> ₱{{ number_format($order->total_amount, 2) }}</p>
                    <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
                </div>
                
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2 mb-3">Customer Information</h5>
                    @if($order->customer)
                        <p><strong>Name:</strong> {{ $order->customer->name }}</p>
                        <p><strong>Phone:</strong> {{ $order->customer->phone_number }}</p>
                    @else
                        <p>No customer information available</p>
                    @endif
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-12">
                    <h5 class="border-bottom pb-2 mb-3">Product Details</h5>
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $order->product ? $order->product->name : 'N/A' }}</td>
                                <td>{{ $order->quantity }}</td>
                                <td>₱{{ number_format($order->price, 2) }}</td>
                                <td>₱{{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="d-flex justify-content-center">
                <form action="{{ route('admin.orders.delete', $order->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    
                    <a href="{{ route('admin.orders') }}" class="btn btn-secondary me-3">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>Delete Order
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 