@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Products Grid -->
        <div class="col-md-7">
            <div class="card pos-card mb-4">
                <div class="pos-card-header d-flex justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-box me-2"></i> Products
                    </div>
                    <div class="category-filter">
                        <div class="btn-group">
                            <a href="{{ route('cashier.pos') }}" class="btn {{ !request('category') ? 'btn-primary' : 'btn-outline-primary' }}">
                                All
                            </a>
                            @foreach($categories as $category)
                                <a href="{{ route('cashier.pos', ['category' => $category]) }}" 
                                   class="btn {{ request('category') == $category ? 'btn-primary' : 'btn-outline-primary' }}">
                                    {{ $category }}
                                </a>
                            @endforeach
                            <a href="{{ route('cashier.products') }}" class="btn btn-success ms-2">
                                <i class="fas fa-sync-alt"></i> Refresh
                            </a>
                        </div>
                    </div>
                </div>
                <div class="pos-card-body">
                    <div class="row">
                        @foreach($products as $product)
                        <div class="col-md-4 mb-3">
                            <div class="product-card" data-product-id="{{ $product->id }}" data-product-name="{{ $product->name }}" data-price="{{ $product->price }}" data-quantity="{{ $product->quantity }}">
                                <img src="{{ asset($product->image) }}" class="product-img">
                                <div class="product-details">
                                    <h5>{{ $product->name }}</h5>
                                    <p class="category-badge badge bg-info {{ $product->category == 'appetizer' ? 'text-dark' : '' }}">{{ $product->category }}</p>
                                    <p class="price">₱{{ number_format($product->price, 2) }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $products->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
            
            <!-- Recent Orders Section -->
            <div class="card pos-card mb-4">
                <div class="pos-card-header">
                    <i class="fas fa-history me-2"></i> Recent Orders
                </div>
                <div class="pos-card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Product</th>
                                    <th>Customer</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ $order->product ? $order->product->name : 'Deleted Product' }}</td>
                                    <td>{{ $order->customer ? $order->customer->name : 'No Customer' }}</td>
                                    <td>{{ $order->quantity }}</td>
                                    <td>₱{{ number_format($order->total_amount, 2) }}</td>
                                    <td>
                                        @if($order->product)
                                        <button class="btn btn-sm btn-outline-primary add-recent-order"
                                            data-id="{{ $order->product->id }}"
                                            data-name="{{ $order->product->name }}"
                                            data-price="{{ $order->price }}"
                                            data-quantity="{{ $order->quantity }}"
                                            data-customer-id="{{ $order->customer ? $order->customer->id : '' }}"
                                            data-order-id="{{ $order->id }}">
                                            <i class="fas fa-plus"></i> Add
                                        </button>
                                        @else
                                        <span class="badge bg-danger">Product unavailable</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">No recent orders found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center mt-3">
                            {{ $recentOrders->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Payment Counter -->
        <div class="col-md-5">
            <div class="card pos-card">
                <div class="pos-card-header">
                    <i class="fas fa-shopping-cart me-2"></i> Current Order
                </div>
                <div class="pos-card-body">
                    <div class="table-responsive">
                        <table class="table order-table">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="cart-items">
                                <!-- Cart items will be dynamically added here -->
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="order-summary">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span id="subtotal">₱0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="fw-bold">Total:</span>
                            <span id="total" class="fw-bold">₱0.00</span>
                        </div>
                        
                        <div class="payment-section">
                            <div class="mb-3">
                                <label class="form-label">Payment Method</label>
                                <select class="form-select" id="payment-method">
                                    <option value="cash">Cash</option>
                                </select>
                            </div>
                            <div class="mb-3" id="cash-amount">
                                <label class="form-label">Cash Amount</label>
                                <input type="number" class="form-control" id="received-amount" step="0.01">
                                <div class="mt-2">
                                    <span>Change: </span>
                                    <span id="change-amount">₱0.00</span>
                                </div>
                            </div>
                            <button class="btn btn-success w-100" id="complete-payment">
                                <i class="fas fa-check-circle me-2"></i> Complete Payment
                            </button>
                        </div>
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

.product-card {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border: none;
    border-radius: 15px;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
}

.product-img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.product-card:hover .product-img {
    transform: scale(1.1);
}

.product-details {
    padding: 20px;
    text-align: center;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
}

.price {
    background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: bold;
    font-size: 1.2rem;
    margin-bottom: 15px;
}

.category-badge {
    background: linear-gradient(135deg, #17a2b8 0%, #117a8b 100%);
    border: none;
    padding: 8px 15px;
}

/* Make appetizer category text color black */
.text-dark {
    color: #000 !important;
}

.btn-primary {
    background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    border: none;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #224abe 0%, #1a3a94 100%);
    transform: translateY(-2px);
}

.btn-danger {
    background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%);
    border: none;
}

.btn-success {
    background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
    border: none;
    transition: all 0.3s ease;
}

.btn-success:hover {
    background: linear-gradient(135deg, #1e7e34 0%, #145523 100%);
    transform: translateY(-2px);
}

.order-summary {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 20px;
    border-radius: 10px;
    margin-top: 25px;
}

.payment-section {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}

/* Pagination Styles */
.pagination {
    margin-bottom: 0;
}

.page-item.active .page-link {
    background-color: #4e73df;
    border-color: #4e73df;
}

.page-link {
    color: #4e73df;
    padding: 0.5rem 0.75rem;
}

.page-link:hover {
    color: #2e59d9;
    background-color: #eaecf4;
    border-color: #dddfeb;
}

.page-item.disabled .page-link {
    color: #858796;
    pointer-events: none;
    background-color: #fff;
    border-color: #dddfeb;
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

.category-badge {
    margin-bottom: 10px;
    display: inline-block;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add product cards click handler for direct add to cart
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const productName = this.getAttribute('data-product-name');
            const price = parseFloat(this.getAttribute('data-price'));
            const maxQuantity = parseInt(this.getAttribute('data-quantity'));
            
            if (!productId || !productName || isNaN(price) || isNaN(maxQuantity)) {
                return; // Skip if invalid data
            }
            
            // Check if product already exists in cart
            const existingRow = document.querySelector(`#cart-items tr[data-product-id="${productId}"]`);
            
            if (existingRow) {
                // If product exists, increment quantity if below max
                const quantityInput = existingRow.querySelector('.quantity-input');
                const currentQuantity = parseInt(quantityInput.value);
                const maxAllowed = parseInt(quantityInput.dataset.max);
                
                if (currentQuantity < maxAllowed) {
                    quantityInput.value = currentQuantity + 1;
                    // Update row total
                    const rowTotal = price * (currentQuantity + 1);
                    existingRow.querySelector('td:nth-child(4)').textContent = `₱${rowTotal.toFixed(2)}`;
                    updateTotals();
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Maximum Quantity Reached',
                        text: `Only ${maxAllowed} units available in stock.`
                    });
                }
            } else {
                // Create new cart item row
                const tr = document.createElement('tr');
                tr.setAttribute('data-product-id', productId);
                tr.innerHTML = `
                    <td>${productName}</td>
                    <td>₱${price.toFixed(2)}</td>
                    <td>
                        <input type="number" class="form-control form-control-sm quantity-input" 
                               value="1" min="1" max="${maxQuantity}" style="width: 70px"
                               data-price="${price}" data-max="${maxQuantity}">
                    </td>
                    <td>₱${price.toFixed(2)}</td>
                    <td>
                        <button class="btn btn-sm btn-danger remove-item">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                `;
                
                // Add to cart
                document.getElementById('cart-items').appendChild(tr);
                
                // Add event listener for quantity input
                const quantityInput = tr.querySelector('.quantity-input');
                quantityInput.addEventListener('input', function() {
                    const maxQuantity = parseInt(this.dataset.max);
                    if (this.value > maxQuantity) {
                        this.value = maxQuantity;
                        alert(`Maximum quantity allowed is ${maxQuantity}`);
                    }
                    updateTotals();
                });
                
                // Add event listener for the remove button
                const removeButton = tr.querySelector('.remove-item');
                removeButton.addEventListener('click', function() {
                    tr.remove();
                    updateTotals();
                });
                
                // Update totals
                updateTotals();
            }
        });
    });

    // Handle adding recent orders to cart
    const addRecentOrderButtons = document.querySelectorAll('.add-recent-order');
    addRecentOrderButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.id;
            const productName = this.dataset.name;
            const price = parseFloat(this.dataset.price);
            const quantity = parseInt(this.dataset.quantity);
            const customerId = this.dataset.customerId || ''; // Handle empty customer ID
            const orderId = this.dataset.orderId || ''; // Handle empty order ID

            // Validate that we have a valid product
            if (!productId || !productName || isNaN(price) || isNaN(quantity)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Product',
                    text: 'The product information is incomplete or invalid.'
                });
                return;
            }

            // Check if product already exists in cart
            const existingRow = document.querySelector(`#cart-items tr[data-product-id="${productId}"]`);
            
            if (existingRow) {
                // If product exists, show warning
                Swal.fire({
                    icon: 'warning',
                    title: 'Product Already Added',
                    text: 'This product is already in the current order.'
                });
                return;
            }

            // Create new cart item row
            const tr = document.createElement('tr');
            tr.setAttribute('data-product-id', productId);
            tr.setAttribute('data-customer-id', customerId);
            tr.setAttribute('data-order-id', orderId);
            tr.innerHTML = `
                <td>${productName}</td>
                <td>₱${price.toFixed(2)}</td>
                <td>
                    <input type="number" class="form-control form-control-sm quantity-input" 
                           value="${quantity}" min="1" max="${quantity}" style="width: 70px"
                           data-price="${price}" data-max="${quantity}">
                </td>
                <td>₱${(price * quantity).toFixed(2)}</td>
                <td>
                    <button class="btn btn-sm btn-danger remove-item">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            `;

            // Add to cart
            document.getElementById('cart-items').appendChild(tr);

            // Mark this order as added in the recent orders table
            const orderRow = document.querySelector(`tr[data-order-id="${orderId}"]`);
            if (orderRow) {
                orderRow.classList.add('bg-light');
                const addButton = orderRow.querySelector('.add-recent-order');
                if (addButton) {
                    addButton.innerHTML = '<i class="fas fa-check"></i> Added';
                    addButton.classList.remove('btn-outline-primary');
                    addButton.classList.add('btn-success');
                    addButton.disabled = true;
                }
            }

            // Add event listener for quantity input
            const quantityInput = tr.querySelector('.quantity-input');
            quantityInput.addEventListener('input', function() {
                const maxQuantity = parseInt(this.dataset.max);
                if (this.value > maxQuantity) {
                    this.value = maxQuantity;
                    alert(`Maximum quantity allowed is ${maxQuantity}`);
                }
                updateTotals();
            });

            // Add event listener for the remove button
            const removeButton = tr.querySelector('.remove-item');
            removeButton.addEventListener('click', function() {
                tr.remove();
                updateTotals();
            });

            // Update totals
            updateTotals();
        });
    });

    // Function to update subtotal and total
    function updateTotals() {
        let subtotal = 0;
        const quantityInputs = document.querySelectorAll('.quantity-input');
        
        quantityInputs.forEach(input => {
            const price = parseFloat(input.dataset.price);
            const quantity = parseInt(input.value);
            const rowTotal = price * quantity;
            
            // Update row total
            const totalCell = input.closest('tr').querySelector('td:nth-child(4)');
            totalCell.textContent = `₱${rowTotal.toFixed(2)}`;
            
            subtotal += rowTotal;
        });

        // Update subtotal and total displays
        document.getElementById('subtotal').textContent = `₱${subtotal.toFixed(2)}`;
        document.getElementById('total').textContent = `₱${subtotal.toFixed(2)}`;

        // Update change amount if cash amount is entered
        const receivedAmount = parseFloat(document.getElementById('received-amount').value) || 0;
        const change = receivedAmount - subtotal;
        document.getElementById('change-amount').textContent = `₱${Math.max(0, change).toFixed(2)}`;
    }

    // Handle received amount input
    document.getElementById('received-amount').addEventListener('input', updateTotals);
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle complete payment
    document.getElementById('complete-payment').addEventListener('click', function() {
        const receivedAmount = parseFloat(document.getElementById('received-amount').value) || 0;
        const totalAmount = parseFloat(document.getElementById('total').textContent.replace('₱', '')) || 0;
        
        if (receivedAmount < totalAmount) {
            Swal.fire({
                icon: 'error',
                title: 'Insufficient Payment',
                text: `Required amount: ₱${totalAmount.toFixed(2)}\nReceived amount: ₱${receivedAmount.toFixed(2)}\nMissing: ₱${(totalAmount - receivedAmount).toFixed(2)}`
            });
            return;
        }

        // Gather items from cart
        const items = [];
        document.querySelectorAll('#cart-items tr').forEach(row => {
            items.push({
                product_id: row.dataset.productId,
                quantity: parseInt(row.querySelector('.quantity-input').value),
                customer_id: row.dataset.customerId || '',
                order_id: row.dataset.orderId || ''
            });
        });

        if (items.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Empty Cart',
                text: 'Please add items to cart before proceeding'
            });
            return;
        }

        // Show loading state
        Swal.fire({
            title: 'Processing Payment',
            text: 'Please wait...',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });

        // Process payment
        fetch('/cashier/order/process-payment', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                received_amount: receivedAmount,
                total_amount: totalAmount,
                items: items,
                payment_method: document.getElementById('payment-method').value
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const change = receivedAmount - data.total_amount;
                Swal.fire({
                    icon: 'success',
                    title: 'Payment Successful!',
                    html: `
                        <div class="text-left">
                            <p>Transaction completed successfully</p>
                            <p><strong>Total Amount:</strong> ₱${data.total_amount.toFixed(2)}</p>
                            <p><strong>Received:</strong> ₱${receivedAmount.toFixed(2)}</p>
                            <p><strong>Change:</strong> ₱${change.toFixed(2)}</p>
                        </div>
                    `
                }).then(() => {
                    // Clear the cart and refresh the page
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred while processing the payment'
            });
        });
    });
});
</script>
@endsection