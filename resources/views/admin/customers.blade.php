@extends('layouts.app')

@section('styles')
<style>
    .customer-table th, .customer-table td {
        vertical-align: middle;
    }
    
    .customer-card {
        border-radius: 15px;
        overflow: hidden;
        border: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    
    .customer-table .badge {
        font-size: 0.85rem;
    }
    
    .customer-name {
        font-weight: 600;
        color: #4f46e5;
    }
    
    .customer-table .btn-action {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin: 0 3px;
        transition: transform 0.2s;
    }
    
    .customer-table .btn-action:hover {
        transform: translateY(-2px);
    }
    
    .card-header {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: white;
        border-bottom: none;
        padding: 1.5rem;
    }
    
    .table-light {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }
    
    .stat-value {
        font-size: 1.25rem;
        font-weight: 600;
        color: #4f46e5;
    }
    
    .search-container {
        position: relative;
        margin-bottom: 20px;
    }
    
    .search-container .form-control {
        padding-left: 40px;
        border-radius: 50px;
    }
    
    .search-icon {
        position: absolute;
        left: 15px;
        top: 10px;
        color: #6c757d;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <h2 class="mb-0"><i class="fas fa-users me-2"></i>Customer Management</h2>
                </div>
            </div>
        </div>
    </div>
    
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    
    <!-- Search Bar -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.customers') }}" method="GET">
                <div class="search-container">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="form-control" name="search" placeholder="Search by customer name or phone number..." value="{{ request('search') }}">
                </div>
            </form>
        </div>
    </div>
    
    <!-- Customer Stats -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Total Customers</h6>
                    <div class="stat-value">{{ $customers->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Total Orders</h6>
                    <div class="stat-value">{{ $customers->sum('orders_count') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Total Revenue</h6>
                    <div class="stat-value">₱{{ number_format($customers->sum('total_spent'), 2) }}</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card customer-card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover customer-table">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Phone Number</th>
                            <th scope="col">Orders</th>
                            <th scope="col">Total Spent</th>
                            <th scope="col">Last Order</th>
                            <th scope="col" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $index => $customer)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <span class="customer-name">{{ $customer->name }}</span>
                            </td>
                            <td>{{ $customer->phone_number }}</td>
                            <td>
                                <span class="badge bg-primary" style="color: #000;">{{ $customer->orders_count }}</span>
                            </td>
                            <td>₱{{ number_format($customer->total_spent, 2) }}</td>
                            <td>
                                @if($customer->last_order_date)
                                    {{ \Carbon\Carbon::parse($customer->last_order_date)->format('M d, Y h:i A') }}
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.customers.show', $customer->id) }}" class="btn btn-primary btn-action">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.customers.confirm-delete', $customer->id) }}" class="btn btn-danger btn-action">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                    <h5>No customers found</h5>
                                    <p class="text-muted">No customers available yet</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection 