@extends('layouts.app')

@section('styles')
<style>
    .low-stock-card {
        border-radius: 15px;
        border: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }
    
    .low-stock-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }
    
    .low-stock-header {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        border-radius: 15px 15px 0 0;
        border-bottom: none;
    }
    
    .low-stock-item {
        border-left: 4px solid #f59e0b;
        transition: all 0.3s ease;
    }
    
    .low-stock-item:hover {
        background: linear-gradient(to right, rgba(245, 158, 11, 0.1), transparent);
    }
    
    .critical-stock {
        border-left: 4px solid #ef4444;
    }
    
    .critical-stock:hover {
        background: linear-gradient(to right, rgba(239, 68, 68, 0.1), transparent);
    }
    
    .badge-low {
        background-color: #f59e0b;
    }
    
    .badge-critical {
        background-color: #ef4444;
    }
    
    .badge-ok {
        background-color: #10b981;
    }
    
    .dashboard-tile {
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }
    
    .dashboard-tile:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }
    
    .dashboard-tile.critical {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        border-left: 5px solid #ef4444;
    }
    
    .dashboard-tile.warning {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border-left: 5px solid #f59e0b;
    }
    
    .dashboard-icon {
        font-size: 2.5rem;
        color: #6b7280;
        margin-right: 15px;
    }
    
    .dashboard-number {
        font-size: 2.5rem;
        font-weight: bold;
    }
    
    .stock-label {
        font-weight: bold;
    }
    
    .pagination-container {
        margin-top: 20px;
        display: flex;
        justify-content: center;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Inventory Stock Monitor</h2>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Summary Stats -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="dashboard-tile critical">
                <div class="d-flex align-items-center">
                    <div class="dashboard-icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div>
                        <div class="dashboard-number">{{ $outOfStockCount }}</div>
                        <div class="text-muted">Out of Stock Products</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="dashboard-tile warning">
                <div class="d-flex align-items-center">
                    <div class="dashboard-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div>
                        <div class="dashboard-number">{{ $lowStockCount }}</div>
                        <div class="text-muted">Low Stock Products</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Low Stock Items -->
    <div class="row">
        <div class="col-md-12">
            <div class="card low-stock-card">
                <div class="card-header low-stock-header">
                    <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Low Stock Products</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($lowStockProducts as $product)
                            @php
                                $isCritical = $product->quantity == 0;
                                $isLow = $product->quantity < $product->lowStock->threshold_quantity;
                            @endphp
                            
                            <li class="list-group-item low-stock-item @if($isCritical) critical-stock @endif">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">{{ $product->name }}</h6>
                                        <small class="text-muted">Category: {{ $product->category }}</small>
                                        <small class="d-block">
                                            <span class="stock-label">stock:</span> <strong>{{ $product->lowStock->threshold_quantity }}</strong>
                                        </small>
                                        @if($product->lowStock->notes)
                                            <small class="d-block text-muted">Notes: {{ $product->lowStock->notes }}</small>
                                        @endif
                                    </div>
                                    <div class="text-end">
                                        <span class="badge @if($isCritical) badge-critical @elseif($isLow) badge-low @else badge-ok @endif">
                                            Current: {{ $product->quantity }}
                                        </span>
                                    </div>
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
                    <div class="pagination-container">
                        {{ $lowStockProducts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 