@extends('layouts.app')

@section('styles')
<style>
    .log-table th, .log-table td {
        vertical-align: middle;
    }
    
    .card {
        border-radius: 15px;
        border: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    
    .badge-update {
        background: linear-gradient(135deg, #93c5fd 0%, #60a5fa 100%);
        color: #000000;
        font-weight: bold;
        padding: 8px 12px;
        font-size: 0.9rem;
    }
    
    .badge-delete {
        background: linear-gradient(135deg, #fca5a5 0%, #f87171 100%);
        color: #000000;
        font-weight: bold;
        padding: 8px 12px;
        font-size: 0.9rem;
    }
    
    .badge {
        color: #000000 !important;
        font-weight: bold;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <h2 class="mb-0"><i class="fas fa-history me-2"></i>Product Logs</h2>
                    <a href="{{ route('admin.products') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Products
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    @if(session('error') || isset($error))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') ?? $error ?? 'An error occurred while retrieving product logs' }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover log-table">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Product</th>
                            <th>Action</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->id ?? 'N/A' }}</td>
                            <td>{{ $log->product_name ?? 'N/A' }}</td>
                            <td>
                                @if(isset($log->action) && $log->action == 'UPDATE')
                                    <span class="badge badge-update text-dark">UPDATE</span>
                                @elseif(isset($log->action) && $log->action == 'DELETE')
                                    <span class="badge badge-delete text-dark">DELETE</span>
                                @else
                                    <span class="badge bg-secondary text-dark">UNKNOWN</span>
                                @endif
                            </td>
                            <td>{{ $log->product_category ? ucfirst($log->product_category) : 'N/A' }}</td>
                            <td>{{ $log->product_price ? '₱' . number_format($log->product_price, 2) : 'N/A' }}</td>
                            <td>{{ $log->product_quantity ?? 'N/A' }}</td>
                            <td>{{ isset($log->created_at) ? \Carbon\Carbon::parse($log->created_at)->format('M d, Y g:i A') : 'N/A' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="fas fa-history fa-3x text-muted mb-3"></i>
                                    <h5>No logs found</h5>
                                    <p class="text-muted">Product logs will appear here when products are updated or deleted</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                @if(isset($logs) && method_exists($logs, 'links'))
                    {{ $logs->links() }}
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 