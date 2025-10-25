@extends('layouts.app')

@section('styles')
<style>
    .order-table th, .order-table td {
        vertical-align: middle;
    }
    
    .order-table .btn-action {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin: 0 3px;
    }
    
    .modal-header {
        border-bottom: 2px solid #f8f9fa;
    }
    
    .modal-footer {
        border-top: 2px solid #f8f9fa;
    }
    
    /* Added CSS for better organization of order details */
    .product-selection {
        max-height: 400px;
        overflow-y: auto;
        padding: 10px;
        border: 1px solid #eee;
        border-radius: 5px;
    }
    
    .product-item {
        border: 1px solid #f0f0f0;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }
    
    .product-item:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .product-item .form-check-input:checked ~ .product-details {
        background-color: #f8f9fa;
    }
    
    .product-details {
        padding: 10px;
        border-radius: 5px;
        margin-top: 10px;
    }
    
    .product-quantity {
        max-width: 80px;
    }
    
    /* Search bar styling */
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
                    <h2 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Order Management</h2>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addOrderModal">
                        <i class="fas fa-plus me-2"></i>Create Order
                    </button>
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
            <form action="{{ route('admin.orders') }}" method="GET">
                <div class="search-container">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="form-control" name="search" placeholder="Search by product name or customer info..." value="{{ request('search') }}">
                </div>
            </form>
        </div>
    </div>
    
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover order-table">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total Amount</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->product ? $order->product->name : 'N/A' }}</td>
                            <td>{{ $order->quantity }}</td>
                            <td>₱ {{ number_format($order->price, 2) }}</td>
                            <td>₱ {{ number_format($order->total_amount, 2) }}</td>
                            <td>
                                @if($order->customer)
                                    {{ $order->customer->name }} <br>
                                    <small class="text-muted">{{ $order->customer->phone_number }}</small>
                                @else
                                    <span class="badge bg-warning" style="color: #000;">No Customer</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $order->status == 'completed' ? 'warning' : 'success' }}" style="color: #000;">
                                    {{ ucfirst('completed') }}
                                </span>
                            </td>
                            <td>{{ $order->created_at->format('M d, Y h:i A') }}</td>
                            <td>
                                <a href="{{ route('admin.orders.confirm-delete', $order->id) }}" class="btn btn-danger btn-action" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <div class="d-flex flex-column align-items-center">
                                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                    <h5>No orders found</h5>
                                    <p class="text-muted">Start by creating your first order</p>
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

<!-- Add Order Modal -->
<div class="modal fade" id="addOrderModal" tabindex="-1" aria-labelledby="addOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addOrderModalLabel"><i class="fas fa-shopping-cart me-2"></i>Create New Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.orders.store') }}" method="POST" id="createOrderForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <h6 class="mb-3">Select Products</h6>
                        <div class="product-selection">
                            @foreach($products as $product)
                            <div class="product-item">
                                <div class="form-check">
                                    <input class="form-check-input product-checkbox" type="checkbox" name="products[]" value="{{ $product->id }}" id="product{{ $product->id }}">
                                    <label class="form-check-label d-flex justify-content-between" for="product{{ $product->id }}">
                                        <div>
                                            <span>{{ $product->name ?? 'Unnamed Product' }}</span>
                                            <span class="badge bg-info ms-2" style="color: #000;">
                                                @if(isset($product->category) && is_object($product->category))
                                                    {{ $product->category->name }}
                                                @elseif(isset($product->category) && is_string($product->category))
                                                    {{ $product->category }}
                                                @else
                                                    No Category
                                                @endif
                                            </span>
                                        </div>
                                        <div>
                                            <span class="badge bg-primary" style="color: #000;">₱{{ number_format($product->price ?? 0, 2) }}</span>
                                            <span class="badge bg-secondary ms-1" style="color: #000;">Stock: {{ $product->quantity ?? 0 }}</span>
                                        </div>
                                    </label>
                                    <div class="product-details">
                                        <div class="d-flex align-items-center">
                                            <label for="quantity{{ $product->id }}" class="form-label me-2 mb-0">Quantity:</label>
                                            <input type="number" class="form-control product-quantity" id="quantity{{ $product->id }}" 
                                                name="quantities[{{ $product->id }}]" min="1" max="{{ $product->quantity ?? 1 }}" value="1">
                                            <small class="text-muted ms-2">Available: {{ $product->quantity ?? 0 }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="mb-2">Customer Information</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="customerName" class="form-label">Customer Name</label>
                                    <input type="text" class="form-control" id="customerName" name="customer_name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="customerPhone" class="form-label">Phone Number</label>
                                    <input type="text" class="form-control" id="customerPhone" name="phone_number" 
                                           pattern="09[0-9]{9}" maxlength="11" 
                                           placeholder="09xxxxxxxxx" required>
                                    <div class="form-text">Phone number must start with 09 and be 11 digits long</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Create Order</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Customer Information Modal -->
<div class="modal fade" id="customerInfoModal" tabindex="-1" aria-labelledby="customerInfoModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user me-2"></i>Customer Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.customers.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="mb-3">Please provide customer information for this order:</p>
                    
                    <input type="hidden" name="order_id" id="customerOrderId" value="{{ session('last_order_id') }}">
                    
                    <div class="mb-3">
                        <label for="customerName" class="form-label">Customer Name</label>
                        <input type="text" class="form-control" id="customerName" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="customerPhone" class="form-label">Phone Number</label>
                        <input type="text" class="form-control" id="customerPhone" name="phone_number" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="customerAge" class="form-label">Age</label>
                        <input type="number" class="form-control" id="customerAge" name="age" min="1" max="120">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save Information</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle phone number input
        const phoneInputs = document.querySelectorAll('input[name="customer_phone"], input[name="phone_number"]');
        phoneInputs.forEach(input => {
            input.addEventListener('input', function(e) {
                // Remove any non-numeric characters
                this.value = this.value.replace(/[^0-9]/g, '');
                
                // Ensure it starts with 09
                if (this.value.length >= 2 && !this.value.startsWith('09')) {
                    this.value = '09' + this.value.substring(2);
                }
                
                // Limit to 11 characters
                if (this.value.length > 11) {
                    this.value = this.value.slice(0, 11);
                }
            });
        });

        // Handle product checkboxes
        const productCheckboxes = document.querySelectorAll('.product-checkbox');
        
        productCheckboxes.forEach(checkbox => {
            const productDetails = checkbox.closest('.product-item').querySelector('.product-details');
            
            // Initially hide product details if checkbox is not checked
            if (!checkbox.checked) {
                productDetails.style.display = 'none';
            }
            
            // Toggle product details visibility when checkbox is clicked
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    productDetails.style.display = 'block';
                } else {
                    productDetails.style.display = 'none';
                }
            });
        });
        
        // Validate quantity inputs
        const quantityInputs = document.querySelectorAll('.product-quantity');
        quantityInputs.forEach(input => {
            input.addEventListener('change', function() {
                const max = parseInt(this.getAttribute('max'));
                const value = parseInt(this.value);
                
                if (value > max) {
                    this.value = max;
                    alert(`Only ${max} items available in stock.`);
                } else if (value < 1) {
                    this.value = 1;
                }
            });
        });
        
        // Form validation before submit
        const createOrderForm = document.getElementById('createOrderForm');
        
        createOrderForm.addEventListener('submit', function(event) {
            const checkedProducts = document.querySelectorAll('.product-checkbox:checked');
            
            if (checkedProducts.length === 0) {
                event.preventDefault();
                alert('Please select at least one product for the order.');
            }
            
            // Validate all quantities before submission
            let quantityError = false;
            checkedProducts.forEach(checkbox => {
                const productId = checkbox.value;
                const quantityInput = document.getElementById(`quantity${productId}`);
                const max = parseInt(quantityInput.getAttribute('max'));
                const value = parseInt(quantityInput.value);
                
                if (value > max) {
                    quantityError = true;
                    quantityInput.value = max;
                }
            });
            
            if (quantityError) {
                event.preventDefault();
                alert('Some quantities were adjusted to match available stock.');
            }
        });
    });
</script>
@endsection
