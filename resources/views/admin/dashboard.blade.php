@extends('layouts.app')

@section('styles')
<style>
    .stat-card {
        border-radius: 15px;
        transition: transform 0.3s, box-shadow 0.3s;
        border: none;
        overflow: hidden;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
    }
    
    .stat-card:nth-child(2) {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }
    
    .stat-card:nth-child(3) {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    }
    
    .stat-card:nth-child(4) {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }
    
    .stat-icon {
        width: 70px;
        height: 70px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(5px);
        color: white;
        margin-right: 1rem;
    }
    
    .card {
        border-radius: 15px;
        border: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    
    .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: none;
        padding: 1.5rem;
    }
    
    .recent-order-item {
        border-left: 4px solid #6366f1;
        transition: all 0.3s ease;
    }
    
    .recent-order-item:hover {
        background: linear-gradient(to right, rgba(99, 102, 241, 0.1), transparent);
    }
    
    .low-stock-item {
        border-left: 4px solid #f59e0b;
        transition: all 0.3s ease;
    }
    
    .low-stock-item:hover {
        background: linear-gradient(to right, rgba(245, 158, 11, 0.1), transparent);
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="mb-0"><i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard</h2>
                </div>
            </div>
        </div>
    </div>
    
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <!-- Total Orders Card -->
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm stat-card bg-primary text-white">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-white text-primary me-3">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div>
                        <h6 class="text-uppercase mb-1">Total Orders</h6>
                        <h2 class="mb-0">{{ $totalOrders }}</h2>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Total Revenue Card -->
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm stat-card bg-success text-white">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-white text-success me-3">
                        <i class="fas fa-peso-sign"></i>
                    </div>
                    <div>
                        <h6 class="text-uppercase mb-1">Total Revenue</h6>
                        <h2 class="mb-0">₱{{ number_format($totalRevenue, 2) }}</h2>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Total Products Card -->
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm stat-card bg-info text-white">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-white text-info me-3">
                        <i class="fas fa-box"></i>
                    </div>
                    <div>
                        <h6 class="text-uppercase mb-1">Total Products</h6>
                        <h2 class="mb-0">{{ $totalProducts }}</h2>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Total Users Card -->
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm stat-card bg-warning text-white">
                <div class="card-body d-flex align-items-center">
                    <div class="stat-icon bg-white text-warning me-3">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <h6 class="text-uppercase mb-1">Total Users</h6>
                        <h2 class="mb-0">{{ $totalUsers }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Orders and Low Stock Products -->
    <div class="row">
        <!-- Recent Orders -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Complete Order</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($recentOrders as $order)
                        <li class="list-group-item recent-order-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $order->product ? $order->product->name : 'N/A' }}</h6>
                                    <small class="text-muted">Quantity: {{ $order->quantity }} | Total:₱{{ number_format($order->quantity * ($order->product ? $order->product->price : 0), 2) }}</small>
                                    <small class="badge bg-warning text-dark ms-2">{{ ucfirst(str_replace('completed', 'pending', strtolower($order->status))) }}</small>
                                </div>
                                <small class="text-muted">{{ $order->created_at->diffForHumans() }}</small>
                            </div>
                        </li>
                        @empty
                        <li class="list-group-item text-center py-4">
                            <i class="fas fa-shopping-cart fa-2x text-muted mb-2"></i>
                            <p class="mb-0">No recent orders found</p>
                        </li>
                        @endforelse
                    </ul>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('admin.orders') }}" class="btn btn-sm btn-primary">View All Orders</a>
                </div>
            </div>
        </div>
        
        <!-- Low Stock Products -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Low Stock Products</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($lowStockProducts as $product)
                        <li class="list-group-item low-stock-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $product->name }}</h6>
                                    <small class="text-muted">Category: {{ $product->category }}</small>
                                </div>
                                <span class="badge bg-warning text-dark">Stock: {{ $product->quantity }}</span>
                            </div>
                        </li>
                        @empty
                        <li class="list-group-item text-center py-4">
                            <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                            <p class="mb-0">All products are well-stocked</p>
                        </li>
                        @endforelse
                    </ul>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('admin.products') }}" class="btn btn-sm btn-primary">Manage Products</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection