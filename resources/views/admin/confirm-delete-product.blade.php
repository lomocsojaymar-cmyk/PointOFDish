@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <h2 class="mb-0"><i class="fas fa-trash me-2"></i>Delete Product</h2>
                    <a href="{{ route('admin.products') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Products
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="text-center mb-4">
                <div class="alert alert-danger">
                    <h4><i class="fas fa-exclamation-triangle me-2"></i>Confirm Product Deletion</h4>
                    <p class="mb-0">This action cannot be undone and will permanently delete the product from the database.</p>
                </div>
            </div>
            
            <div class="row align-items-center mb-4">
                <div class="col-md-8">
                    <h3>{{ $product->name }}</h3>
                    <p><strong>Category:</strong> {{ ucfirst($product->category) }}</p>
                    <p><strong>Price:</strong> ₱{{ number_format($product->price, 2) }}</p>
                    <p><strong>Quantity:</strong> {{ $product->quantity }}</p>
                    <p><strong>Created at:</strong> {{ $product->created_at->format('M d, Y') }}</p>
                </div>
                
                <div class="col-md-4">
                    @if($product->image)
                        <div class="text-center">
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="img-thumbnail" style="max-height: 200px;">
                        </div>
                    @else
                        <div class="text-center">
                            <img src="{{ asset('images/no-image.png') }}" alt="No Image" class="img-thumbnail" style="max-height: 200px;">
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="d-flex justify-content-center">
                <form action="{{ route('admin.products.delete', $product->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    
                    <a href="{{ route('admin.products') }}" class="btn btn-secondary me-3">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>Delete Product
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 