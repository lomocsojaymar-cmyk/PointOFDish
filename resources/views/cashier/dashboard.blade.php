@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Total Sales Card -->
        <div class="col-md-6 mb-4 mx-auto">
            <div class="card sales-card">
                <div class="card-header text-white">
                    <h5 class="mb-0 text-center"><i class="fas fa-peso-sign me-2"></i>Total Sales</h5>
                </div>
                <div class="card-body text-center">
                    <h2 class="display-4">₱{{ number_format($totalSales, 2) }}</h2>
                </div>
            </div>
        </div>

        <!-- Today's Orders Table -->
        <div class="col-12">
            <div class="card orders-card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Today's Orders</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                    <th>Payment Method</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($todaysOrders as $order)
                                <tr>
                                    <td>{{ $order->created_at->format('h:i A') }}</td>
                                    <td>
                                        @if($order->product)
                                            {{ $order->product->name }}
                                        @else
                                            <span class="text-muted">Deleted Product</span>
                                        @endif
                                    </td>
                                    <td>{{ $order->quantity }}</td>
                                    <td>₱{{ number_format($order->price, 2) }}</td>
                                    <td>₱{{ number_format($order->total_amount, 2) }}</td>
                                    <td>{{ ucfirst($order->payment_method) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">No orders for today</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                        
                        <!-- Pagination Links -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $todaysOrders->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.sales-card {
    background: linear-gradient(135deg, #6B73FF 0%, #000DFF 100%);
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.sales-card:hover {
    transform: translateY(-5px);
}

.sales-card .card-header {
    background: rgba(255, 255, 255, 0.1);
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.sales-card .card-body {
    color: white;
}

.orders-card {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}

.orders-card .card-header {
    background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    color: white;
    border-radius: 15px 15px 0 0;
}

.table {
    margin-bottom: 0;
}

.table thead th {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-bottom: 2px solid #dee2e6;
}

.table tbody tr:hover {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}
</style>
@endsection