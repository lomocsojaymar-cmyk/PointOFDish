@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card pos-card mb-4">
                <div class="pos-card-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-box me-2"></i> Products (Using Stored Procedure)
                    </div>
                    <div class="category-filter">
                        <div class="btn-group">
                            <a href="{{ route('cashier.products') }}" class="btn {{ $category == 'all' ? 'btn-primary' : 'btn-outline-primary' }}">
                                All
                            </a>
                            @foreach($categories as $cat)
                                <a href="{{ route('cashier.products', ['category' => $cat]) }}" 
                                   class="btn {{ $category == $cat ? 'btn-primary' : 'btn-outline-primary' }}">
                                    {{ $cat }}
                                </a>
                            @endforeach
                            <a href="{{ route('cashier.pos') }}" class="btn btn-info ms-2">
                                <i class="fas fa-arrow-left"></i> Back to POS
                            </a>
                        </div>
                    </div>
                </div>
                <div class="pos-card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Stock Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->category }}</td>
                                    <td>₱{{ number_format($product->price, 2) }}</td>
                                    <td>{{ $product->quantity }}</td>
                                    <td>
                                        @if($product->stock_status == 'low')
                                            <span class="badge bg-danger text-dark">Low Stock</span>
                                        @elseif($product->stock_status == 'medium')
                                            <span class="badge bg-warning text-dark">Medium Stock</span>
                                        @else
                                            <span class="badge bg-success  text-dark">High Stock</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">No products found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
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

.category-filter {
    display: flex;
    overflow-x: auto;
    padding: 5px;
}

.category-filter .btn-group {
    display: flex;
    gap: 5px;
}

.category-filter .btn {
    white-space: nowrap;
    padding: 5px 15px;
}
</style>
@endsection 