@extends('layouts.app')

@section('styles')
<style>
    .customer-profile {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: white;
        border-radius: 15px;
        padding: 20px;
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
    }
    
    .customer-initial {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: bold;
    }
    
    .customer-info {
        margin-left: 20px;
    }
    
    .customer-name {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 5px;
    }
    
    .stats-card {
        border-radius: 15px;
        overflow: hidden;
        transition: transform 0.3s;
        border: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    
    .stats-card:hover {
        transform: translateY(-5px);
    }
    
    .stat-icon {
        font-size: 2rem;
        margin-right: 15px;
        color: #4f46e5;
    }
    
    .stat-title {
        font-size: 0.9rem;
        color: #6c757d;
        margin-bottom: 5px;
    }
    
    .stat-value {
        font-size: 1.5rem;
        font-weight: bold;
        color: #333;
    }
    
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 3px;
        background: #e9ecef;
        border-radius: 3px;
    }
    
    .timeline-item {
        position: relative;
        padding-bottom: 1.5rem;
    }
    
    .timeline-point {
        position: absolute;
        left: -38.5px;
        top: 0;
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background: #4f46e5;
        border: 3px solid white;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
    }
    
    .timeline-content {
        background: white;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    
    .product-badge {
        background: #f3f4f6;
        color: #4b5563;
        padding: 5px 10px;
        border-radius: 15px;
        margin-right: 5px;
        font-size: 0.85rem;
    }
    
    .order-card {
        border-radius: 15px;
        border: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 20px;
        transition: transform 0.3s;
    }
    
    .order-card:hover {
        transform: translateY(-3px);
    }
    
    .order-header {
        background: #f9fafb;
        padding: 15px;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        border-bottom: 1px solid #f3f4f6;
    }
    
    .order-body {
        padding: 15px;
    }
    
    .order-id {
        font-weight: bold;
        color: #4f46e5;
    }
    
    .order-date {
        color: #6c757d;
        font-size: 0.9rem;
    }
    
    .order-amount {
        font-weight: bold;
        color: #333;
    }
    
    .tab-content {
        padding-top: 20px;
    }
    
    .nav-tabs .nav-link {
        border: none;
        padding: 10px 20px;
        border-radius: 30px;
        margin-right: 10px;
        color: #6c757d;
    }
    
    .nav-tabs .nav-link.active {
        background: #4f46e5;
        color: white;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <h2 class="mb-0"><i class="fas fa-user me-2"></i>Customer Details</h2>
                    <a href="{{ route('admin.customers') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Customers
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Customer Profile -->
    <div class="customer-profile shadow">
        <div class="d-flex align-items-center">
            <div class="customer-initial">
                {{ strtoupper(substr($customer->name, 0, 1)) }}
            </div>
            <div class="customer-info">
                <div class="customer-name">{{ $customer->name }}</div>
                <div class="d-flex align-items-center">
                    <i class="fas fa-phone-alt me-2"></i>
                    <span>{{ $customer->phone_number }}</span>
                </div>
                @if($customer->age)
                <div class="d-flex align-items-center mt-1">
                    <i class="fas fa-birthday-cake me-2"></i>
                    <span>{{ $customer->age }} years old</span>
                </div>
                @endif
                <div class="d-flex align-items-center mt-1">
                    <i class="fas fa-calendar-alt me-2"></i>
                    <span>Customer since {{ $customer->created_at->format('M d, Y') }}</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Customer Stats -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div>
                            <div class="stat-title">Total Orders</div>
                            <div class="stat-value">{{ $customerView->orders_count }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div>
                            <div class="stat-title">Total Spent</div>
                            <div class="stat-value">₱{{ number_format($customerView->total_spent, 2) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div>
                            <div class="stat-title">Average Order Value</div>
                            <div class="stat-value">₱{{ number_format($customerView->orders_count > 0 ? ($customerView->total_spent / $customerView->orders_count) : 0, 2) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Content Tabs -->
    <ul class="nav nav-tabs" id="customerTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab" aria-controls="orders" aria-selected="true">
                <i class="fas fa-receipt me-2"></i>Order History
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab" aria-controls="products" aria-selected="false">
                <i class="fas fa-box me-2"></i>Favorite Products
            </button>
        </li>
    </ul>
    
    <div class="tab-content" id="customerTabsContent">
        <!-- Orders Tab -->
        <div class="tab-pane fade show active" id="orders" role="tabpanel" aria-labelledby="orders-tab">
            <div class="timeline">
                @forelse($customer->orders as $order)
                <div class="timeline-item">
                    <div class="timeline-point"></div>
                    <div class="timeline-content">
                        <div class="order-card">
                            <div class="order-header d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="order-id">#{{ $order->id }}</span>
                                    <span class="order-date ms-3">{{ $order->created_at->format('M d, Y h:i A') }}</span>
                                </div>
                                <div class="order-amount">
                                    Total: ₱{{ number_format($order->total_amount, 2) }}
                                </div>
                            </div>
                            <div class="order-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="mb-1"><strong>Product:</strong> {{ $order->product ? $order->product->name : 'N/A' }}</p>
                                        <p class="mb-1"><strong>Quantity:</strong> {{ $order->quantity }}</p>
                                        <p class="mb-0"><strong>Price:</strong> ₱{{ number_format($order->price, 2) }}</p>
                                    </div>
                                    <span class="badge bg-{{ $order->status == 'completed' ? 'success' : 'warning' }}" style="color: #000;">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-5">
                    <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                    <h5>No Orders Found</h5>
                    <p class="text-muted">This customer hasn't placed any orders yet.</p>
                </div>
                @endforelse
            </div>
        </div>
        
        <!-- Products Tab -->
        <div class="tab-pane fade" id="products" role="tabpanel" aria-labelledby="products-tab">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4">Most Purchased Products</h5>
                    
                    @if($mostPurchasedProducts->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product Name</th>
                                    <th class="text-end">Quantity Purchased</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mostPurchasedProducts as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td class="text-end">{{ $product->total_quantity }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-box fa-3x text-muted mb-3"></i>
                        <h5>No Products Found</h5>
                        <p class="text-muted">This customer hasn't purchased any products yet.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 