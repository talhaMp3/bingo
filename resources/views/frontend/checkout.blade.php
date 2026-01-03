<style>
    body {
        background: #f5f5f5;
    }

    .checkout-container {
        max-width: 1200px;
        margin: 80px auto 40px;
        padding: 0 20px;
    }

    .checkout-grid {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 30px;
        margin-top: 30px;
    }

    .checkout-section {
        background: white;
        border-radius: 8px;
        padding: 30px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .section-title {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #333;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #555;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        transition: border-color 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: #28a745;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .saved-address {
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .saved-address:hover {
        border-color: #28a745;
    }

    .saved-address.selected {
        border-color: #28a745;
        background: #f0f9f4;
    }

    .saved-address h6 {
        margin: 0 0 8px 0;
        font-size: 16px;
        color: #333;
    }

    .saved-address p {
        margin: 4px 0;
        font-size: 14px;
        color: #666;
    }

    .payment-option {
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 15px;
        cursor: pointer;
        display: flex;
        align-items: center;
        transition: all 0.3s;
    }

    .payment-option:hover {
        border-color: #28a745;
    }

    .payment-option.selected {
        border-color: #28a745;
        background: #f0f9f4;
    }

    .payment-option input[type="radio"] {
        margin-right: 15px;
        width: 20px;
        height: 20px;
    }

    .payment-info h6 {
        margin: 0 0 5px 0;
        font-size: 16px;
    }

    .payment-info p {
        margin: 0;
        font-size: 13px;
        color: #666;
    }

    .order-summary {
        background: white;
        border-radius: 8px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        position: sticky;
        top: 100px;
    }

    .summary-title {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #333;
    }

    .cart-item {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #f0f0f0;
    }

    .cart-item:last-child {
        border-bottom: none;
    }

    .item-image {
        width: 70px;
        height: 70px;
        border-radius: 6px;
        object-fit: cover;
    }

    .item-details {
        flex: 1;
    }

    .item-details h6 {
        margin: 0 0 5px 0;
        font-size: 14px;
        color: #333;
    }

    .item-details .variant {
        font-size: 13px;
        color: #666;
        margin-bottom: 5px;
    }

    .item-details .price {
        font-size: 15px;
        font-weight: 600;
        color: #28a745;
    }

    .item-details .qty {
        font-size: 13px;
        color: #666;
    }

    .coupon-box {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 6px;
        margin: 20px 0;
    }

    .coupon-input {
        display: flex;
        gap: 10px;
    }

    .coupon-input input {
        flex: 1;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
    }

    .btn-apply {
        padding: 10px 20px;
        background: #333;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
    }

    .btn-apply:hover {
        background: #555;
    }

    .coupon-message {
        margin-top: 10px;
        font-size: 13px;
    }

    .coupon-message.success {
        color: #28a745;
    }

    .coupon-message.error {
        color: #dc3545;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        font-size: 14px;
        color: #666;
    }

    .summary-row.total {
        margin-top: 15px;
        padding-top: 15px;
        border-top: 2px solid #e0e0e0;
        font-size: 18px;
        font-weight: 600;
        color: #333;
    }

    .btn-checkout {
        width: 100%;
        padding: 15px;
        background: #28a745;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 20px;
        transition: background 0.3s;
    }

    .btn-checkout:hover {
        background: #218838;
    }

    .btn-checkout:disabled {
        background: #ccc;
        cursor: not-allowed;
    }

    .add-address-btn {
        padding: 10px 20px;
        background: transparent;
        color: #28a745;
        border: 2px solid #28a745;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
        margin-top: 10px;
    }

    .add-address-btn:hover {
        background: #28a745;
        color: white;
    }

    .address-form {
        margin-top: 20px;
    }

    @media (max-width: 968px) {
        .checkout-grid {
            grid-template-columns: 1fr;
        }

        .order-summary {
            position: static;
        }

        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<main>
    <div class="checkout-container">
        <h2>Checkout</h2>
        
        <div class="checkout-grid">
            <!-- Left Column -->
            <div>
                <!-- Delivery Address Section -->
                <div class="checkout-section">
                    <h3 class="section-title">Delivery Address</h3>
                    
                    @if($savedAddresses->count() > 0)
                        <div id="savedAddresses">
                            @foreach($savedAddresses as $address)
                                <div class="saved-address {{ $address->is_default ? 'selected' : '' }}" 
                                     onclick="selectAddress({{ $address->id }})">
                                    <input type="radio" name="address_id" value="{{ $address->id }}" 
                                           {{ $address->is_default ? 'checked' : '' }} style="display:none;">
                                    <h6>{{ $address->full_name }}</h6>
                                    <p>{{ $address->address_line1 }}</p>
                                    @if($address->address_line2)
                                        <p>{{ $address->address_line2 }}</p>
                                    @endif
                                    <p>{{ $address->city }}, {{ $address->state }} - {{ $address->postal_code }}</p>
                                    <p>Phone: {{ $address->phone }}</p>
                                </div>
                            @endforeach
                            <button type="button" class="add-address-btn" onclick="toggleAddressForm()">
                                + Add New Address
                            </button>
                        </div>
                    @endif

                    <div id="addressForm" class="address-form" style="{{ $savedAddresses->count() > 0 ? 'display:none;' : '' }}">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Full Name *</label>
                                <input type="text" class="form-control" name="full_name" required>
                            </div>
                            <div class="form-group">
                                <label>Phone *</label>
                                <input type="tel" class="form-control" name="phone" maxlength="10" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Address Line 1 *</label>
                            <input type="text" class="form-control" name="address_line1" required>
                        </div>

                        <div class="form-group">
                            <label>Address Line 2</label>
                            <input type="text" class="form-control" name="address_line2">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>City *</label>
                                <input type="text" class="form-control" name="city" required>
                            </div>
                            <div class="form-group">
                                <label>State *</label>
                                <input type="text" class="form-control" name="state" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>PIN Code *</label>
                            <input type="text" class="form-control" name="postal_code" maxlength="6" required>
                        </div>

                        @if($savedAddresses->count() > 0)
                            <button type="button" class="btn-apply" onclick="toggleAddressForm()">
                                Cancel
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Payment Method Section -->
                <div class="checkout-section" style="margin-top: 20px;">
                    <h3 class="section-title">Payment Method</h3>
                    
                    <div class="payment-option selected" onclick="selectPayment('online')">
                        <input type="radio" name="payment_method" value="online" checked>
                        <div class="payment-info">
                            <h6>Online Payment</h6>
                            <p>Pay securely with card, UPI, or net banking</p>
                        </div>
                    </div>


                </div>
            </div>

            <!-- Right Column - Order Summary -->
            <div>
                <div class="order-summary">
                    <h4 class="summary-title">Order Summary</h4>

                    <div style="max-height: 300px; overflow-y: auto;">
                        @foreach($cartItems as $item)
                            @php
                                $images = $item->product->image;
                                $firstImage = $images[0] ?? 'default.jpg';
                                $price = $item->variant 
                                    ? ($item->variant->discount_price ?: $item->variant->price)
                                    : ($item->product->discount_price ?: $item->product->price);
                            @endphp
                            <div class="cart-item">
                                <img src="{{ asset('storage/products/' . $firstImage) }}" 
                                     alt="{{ $item->product->name }}" class="item-image">
                                <div class="item-details">
                                    <h6>{{ $item->product->name }}</h6>
                                    @if($item->variant)
                                        <p class="variant">{{ $item->variant->variant_name }}</p>
                                    @endif
                                    <p class="qty">Qty: {{ $item->qty }}</p>
                                    <p class="price">₹{{ number_format($price) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="coupon-box">
                        <div class="coupon-input">
                            <input type="text" id="couponCode" placeholder="Coupon code">
                            <button class="btn-apply" onclick="applyCoupon()">Apply</button>
                        </div>
                        <div id="couponMessage" class="coupon-message"></div>
                    </div>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>₹<span id="subtotal">{{ number_format($subtotal) }}</span></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span style="color: #28a745;">Shipping charges are not included</span>
                    </div>
                    <div class="summary-row" id="discountRow" style="display: none;">
                        <span>Discount</span>
                        <span style="color: #28a745;" id="discount">-₹0</span>
                    </div>
                    {{-- <div class="summary-row">
                        <span>Tax (GST 18%)</span>
                        <span>₹<span id="tax">{{ number_format($taxAmount) }}</span></span>
                    </div> --}}
                    <div class="summary-row total">
                        <span>Total</span>
                        <span>₹<span id="total">{{ number_format($totalAmount) }}</span></span>
                    </div>

                    <button class="btn-checkout" id="checkoutBtn" onclick="placeOrder()">
                        Place Order
                    </button>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
let selectedAddressId = {{ $savedAddresses->where('is_default', 1)->first()->id ?? 'null' }};
let selectedPayment = 'online';
let appliedCouponData = null;
const baseSubtotal = {{ $subtotal }};

function selectAddress(id) {
    document.querySelectorAll('.saved-address').forEach(el => el.classList.remove('selected'));
    event.currentTarget.classList.add('selected');
    selectedAddressId = id;
    document.querySelector(`input[value="${id}"]`).checked = true;
}

function selectPayment(method) {
    document.querySelectorAll('.payment-option').forEach(el => el.classList.remove('selected'));
    event.currentTarget.classList.add('selected');
    selectedPayment = method;
    document.querySelector(`input[value="${method}"]`).checked = true;
}

function toggleAddressForm() {
    const form = document.getElementById('addressForm');
    const savedSection = document.getElementById('savedAddresses');
    if (form.style.display === 'none') {
        form.style.display = 'block';
        if (savedSection) savedSection.style.display = 'none';
    } else {
        form.style.display = 'none';
        if (savedSection) savedSection.style.display = 'block';
    }
}

function applyCoupon() {
    const code = document.getElementById('couponCode').value.trim();
    const message = document.getElementById('couponMessage');
    
    if (!code) {
        message.className = 'coupon-message error';
        message.textContent = 'Please enter a coupon code';
        return;
    }

    fetch('{{ route("customer.checkout.applyCoupon") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            coupon_code: code,
            subtotal: baseSubtotal
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            appliedCouponData = data;
            message.className = 'coupon-message success';
            message.textContent = `✓ Coupon applied! You saved ₹${data.discount}`;
            updateTotals();
        } else {
            message.className = 'coupon-message error';
            message.textContent = data.message;
        }
    })
    .catch(() => {
        message.className = 'coupon-message error';
        message.textContent = 'Error applying coupon';
    });
}

function updateTotals() {
    const discount = appliedCouponData ? appliedCouponData.discount : 0;
    const taxableAmount = baseSubtotal - discount;
    const tax = taxableAmount * 0.18;
    const total = baseSubtotal - discount + tax;

    if (discount > 0) {
        document.getElementById('discountRow').style.display = 'flex';
        document.getElementById('discount').textContent = `-₹${Math.round(discount)}`;
    }

    document.getElementById('tax').textContent = Math.round(tax);
    document.getElementById('total').textContent = Math.round(total);
}

function getAddressData() {
    if (selectedAddressId) {
        return { selected_address: selectedAddressId };
    }
    
    const form = document.getElementById('addressForm');
    return {
        full_name: form.querySelector('[name="full_name"]').value,
        phone: form.querySelector('[name="phone"]').value,
        address_line1: form.querySelector('[name="address_line1"]').value,
        address_line2: form.querySelector('[name="address_line2"]').value,
        city: form.querySelector('[name="city"]').value,
        state: form.querySelector('[name="state"]').value,
        postal_code: form.querySelector('[name="postal_code"]').value,
        country: 'India'
    };
}

function placeOrder() {
    const btn = document.getElementById('checkoutBtn');
    btn.disabled = true;
    btn.textContent = 'Processing...';

    const addressData = getAddressData();
    const data = {
        ...addressData,
        payment_method: selectedPayment,
        coupon_code: document.getElementById('couponCode').value,
        _token: '{{ csrf_token() }}'
    };

    fetch('{{ route("customer.checkout.createOrder") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(response => {
        if (response.status === 'success') {
            if (selectedPayment === 'online' && response.razorpay_order_id) {
                openRazorpay(response);
            } else {
                processPayment(response.order_id);
            }
        } else {
            alert(response.message);
            btn.disabled = false;
            btn.textContent = 'Place Order';
        }
    })
    .catch(() => {
        alert('Error creating order');
        btn.disabled = false;
        btn.textContent = 'Place Order';
    });
}

function openRazorpay(response) {
    const options = {
        key: response.razorpay_key,
        amount: Math.round(response.amount * 100),
        currency: 'INR',
        name: 'Bingo Cycles',
        order_id: response.razorpay_order_id,
        handler: function(res) {
            verifyPayment(response.order_id, res);
        },
        modal: {
            ondismiss: function() {
                document.getElementById('checkoutBtn').disabled = false;
                document.getElementById('checkoutBtn').textContent = 'Place Order';
            }
        }
    };

    const rzp = new Razorpay(options);
    rzp.open();
}

function verifyPayment(orderId, razorpayData) {
    fetch('{{ route("customer.checkout.processPayment") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            order_id: orderId,
            payment_method: 'online',
            razorpay_payment_id: razorpayData.razorpay_payment_id,
            razorpay_order_id: razorpayData.razorpay_order_id,
            razorpay_signature: razorpayData.razorpay_signature
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            window.location.href = data.redirect;
        } else {
            alert(data.message);
        }
    });
}

function processPayment(orderId) {
    fetch('{{ route("customer.checkout.processPayment") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            order_id: orderId,
            payment_method: 'cod'
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            window.location.href = data.redirect;
        } else {
            alert(data.message);
        }
    });
}
</script>