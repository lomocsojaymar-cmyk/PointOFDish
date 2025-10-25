@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card pos-card">
                <div class="pos-card-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-user me-2"></i> Customer Profile
                    </div>
                    <div>
                        <a href="{{ route('cashier.pos') }}" class="btn btn-info">
                            <i class="fas fa-arrow-left"></i> Back to POS
                        </a>
                    </div>
                </div>
                <div class="pos-card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h3>{{ $customer->name }}</h3>
                            <p><strong>Phone:</strong> {{ $customer->phone_number }}</p>
                            @if($customer->age)
                            <p><strong>Age:</strong> {{ $customer->age }}</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            @if(!empty($summary))
                            <div class="customer-stats">
                                <h4>Customer Statistics</h4>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="stat-card bg-primary text-white p-3 rounded">
                                            <h5>Total Orders</h5>
                                            <h3>{{ $summary[0]->total_orders }}</h3>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="stat-card bg-success text-white p-3 rounded">
                                            <h5>Total Spent</h5>
                                            <h3>₱{{ number_format($summary[0]->total_spent, 2) }}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Most Purchased Products -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card pos-card">
                <div class="pos-card-header">
                    <i class="fas fa-star me-2"></i> Most Purchased Products
                </div>
                <div class="pos-card-body">
                    @if(!empty($popularProducts))
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Orders</th>
                                    <th>Total Spent</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($popularProducts as $product)
                                <tr>
                                    <td>{{ $product->product_name }}</td>
                                    <td>{{ $product->total_quantity }}</td>
                                    <td>{{ $product->order_count }}</td>
                                    <td>₱{{ number_format($product->total_spent, 2) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">No purchase data found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="alert alert-info">No purchase data available.</div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card pos-card">
                <div class="pos-card-header">
                    <i class="fas fa-chart-line me-2"></i> Purchase Trends
                </div>
                <div class="pos-card-body">
                    @if(!empty($popularProducts))
                        <canvas id="purchaseChart" width="400" height="250"></canvas>
                    @else
                        <div class="alert alert-info">No purchase data available for chart display.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Order History -->
    <div class="row">
        <div class="col-12">
            <div class="card pos-card">
                <div class="pos-card-header">
                    <i class="fas fa-history me-2"></i> Order History
                </div>
                <div class="pos-card-body">
                    @if(!empty($orderDetails))
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                    <th>Payment Method</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orderDetails as $order)
                                <tr>
                                    <td>{{ $order->order_id }}</td>
                                    <td>{{ $order->product_name }}</td>
                                    <td>{{ $order->quantity }}</td>
                                    <td>₱{{ number_format($order->price, 2) }}</td>
                                    <td>₱{{ number_format($order->total_amount, 2) }}</td>
                                    <td>{{ ucfirst($order->payment_method) }}</td>
                                    <td>{{ date('M d, Y h:i A', strtotime($order->order_date)) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">No orders found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="alert alert-info">No order history available.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.pos-card {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    margin-bottom: 20px;
}

.pos-card:hover {
    transform: translateY(-5px);
}

.pos-card-header {
    background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    color: white;
    padding: 20px;
    border-radius: 15px 15px 0 0;
    border-bottom: none;
}

.pos-card-body {
    padding: 25px;
}

.stat-card {
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.customer-stats h3 {
    font-size: 1.8rem;
    margin-bottom: 0;
}
</style>

@if(!empty($popularProducts))
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var ctx = document.getElementById('purchaseChart').getContext('2d');
    
    // Extract data for chart
    var labels = [@foreach($popularProducts as $product) '{{ $product->product_name }}', @endforeach];
    var quantities = [@foreach($popularProducts as $product) {{ $product->total_quantity }}, @endforeach];
    var spent = [@foreach($popularProducts as $product) {{ $product->total_spent }}, @endforeach];
    
    var chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Quantity',
                data: quantities,
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }, {
                label: 'Spent (₱)',
                data: spent,
                backgroundColor: 'rgba(75, 192, 192, 0.7)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1,
                type: 'line',
                yAxisID: 'y1'
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Quantity'
                    }
                },
                y1: {
                    beginAtZero: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Amount (₱)'
                    },
                    grid: {
                        drawOnChartArea: false
                    }
                }
            },
            responsive: true,
            maintainAspectRatio: false
        }
    });
});
</script>
@endif
@endsection 