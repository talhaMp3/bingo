<style>
    body {
        background: #f5f5f5;
    }

    .success-container {
        max-width: 800px;
        margin: 100px auto 40px;
        padding: 0 20px;
    }

    .success-card {
        background: white;
        border-radius: 12px;
        padding: 50px 40px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .success-icon {
        width: 100px;
        height: 100px;
        background: #d4edda;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        animation: scaleIn 0.5s ease;
    }

    .success-icon svg {
        width: 60px;
        height: 60px;
        stroke: #28a745;
        stroke-width: 3;
        fill: none;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    @keyframes scaleIn {
        0% {
            transform: scale(0);
        }
        50% {
            transform: scale(1.1);
        }
        100% {
            transform: scale(1);
        }
    }

    .success-title {
        font-size: 32px;
        font-weight: 700;
        color: #28a745;
        margin-bottom: 15px;
    }

    .success-message {
        font-size: 16px;
        color: #666;
        margin-bottom: 30px;
        line-height: 1.6;
    }

    .order-info {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 25px;
        margin: 30px 0;
        text-align: left;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #e0e0e0;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        font-weight: 500;
        color: #555;
    }

    .info-value {
        color: #333;
        font-weight: 600;
    }

    .order-id {
        color: #28a745;
        font-size: 18px;
    }

    .order-items {
        margin: 30px 0;
        text-align: left;
    }

    .items-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #333;
    }

    .item-card {
        display: flex;
        gap: 15px;
        padding: 15px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .item-image {
        width: 80px;
        height: 80px;
        border-radius: 6px;
        object-fit: cover;
    }

    .item-details {
        flex: 1;
    }

    .item-name {
        font-size: 16px;
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
    }

    .item-variant {
        font-size: 14px;
        color: #666;
        margin-bottom: 5px;
    }

    .item-qty {
        font-size: 14px;
        color: #666;
    }

    .item-price {
        font-size: 16px;
        font-weight: 600;
        color: #28a745;
        text-align: right;
    }

    .delivery-info {
        background: #fff3cd;
        border-left: 4px solid #ffc107;
        padding: 20px;
        border-radius: 6px;
        margin: 30px 0;
        text-align: left;
    }

    .delivery-info h4 {
        font-size: 16px;
        font-weight: 600;
        color: #856404;
        margin-bottom: 10px;
    }

    .delivery-info p {
        font-size: 14px;
        color: #856404;
        margin: 5px 0;
        line-height: 1.6;
    }

    .action-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-top: 40px;
    }

    .btn {
        padding: 14px 30px;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        border: none;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }

    .btn-primary {
        background: #28a745;
        color: white;
    }

    .btn-primary:hover {
        background: #218838;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    }

    .btn-secondary {
        background: white;
        color: #333;
        border: 2px solid #ddd;
    }

    .btn-secondary:hover {
        background: #f8f9fa;
        border-color: #28a745;
        transform: translateY(-2px);
    }

    .social-share {
        margin-top: 30px;
        padding-top: 30px;
        border-top: 1px solid #e0e0e0;
    }

    .social-share p {
        font-size: 14px;
        color: #666;
        margin-bottom: 15px;
    }

    .social-icons {
        display: flex;
        gap: 10px;
        justify-content: center;
    }

    .social-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: transform 0.3s;
    }

    .social-icon:hover {
        transform: scale(1.1);
    }

    .social-icon.whatsapp {
        background: #25D366;
        color: white;
    }

    .social-icon.twitter {
        background: #1DA1F2;
        color: white;
    }

    .social-icon.facebook {
        background: #4267B2;
        color: white;
    }

    @media (max-width: 768px) {
        .success-card {
            padding: 30px 20px;
        }

        .success-title {
            font-size: 24px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn {
            width: 100%;
        }

        .item-card {
            flex-direction: column;
        }

        .item-price {
            text-align: left;
            margin-top: 10px;
        }
    }
</style>

<main>
    <div class="success-container">
        <div class="success-card">
            <!-- Success Icon -->
            <div class="success-icon">
                <svg viewBox="0 0 52 52">
                    <circle cx="26" cy="26" r="25"/>
                    <path d="M14 27l7 7 16-16"/>
                </svg>
            </div>

            <!-- Success Message -->
            <h1 class="success-title">Order Placed Successfully!</h1>
            <p class="success-message">
                Thank you for your order. We've received your payment and your order is being processed.
                <br>You will receive a confirmation email shortly.
            </p>

            <!-- Order Information -->
            <div class="order-info">
                <div class="info-row">
                    <span class="info-label">Order ID:</span>
                    <span class="info-value order-id">#{{ $order->id }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Order Date:</span>
                    <span class="info-value">{{ $order->created_at->format('M d, Y - h:i A') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Payment Method:</span>
                    <span class="info-value">{{ ucfirst($order->payment_method) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Payment Status:</span>
                    <span class="info-value" style="color: #28a745;">
                        {{ $order->payment_status === 'paid' ? 'Paid' : 'Pending' }}
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Total Amount:</span>
                    <span class="info-value" style="font-size: 20px; color: #28a745;">
                        ₹{{ number_format($order->total_amount) }}
                    </span>
                </div>
            </div>

            <!-- Order Items -->
            <div class="order-items">
                <h3 class="items-title">Order Items</h3>
                @foreach($order->orderItems as $item)
                    @php
                        $images = $item->product->image;
                        $firstImage = $images[0] ?? 'default.jpg';
                    @endphp
                    <div class="item-card">
                        <img src="{{ asset('storage/products/' . $firstImage) }}" 
                             alt="{{ $item->product->name }}" 
                             class="item-image">
                        <div class="item-details">
                            <div class="item-name">{{ $item->product->name }}</div>
                            @if($item->variant)
                                <div class="item-variant">Variant: {{ $item->variant->variant_name }}</div>
                            @endif
                            <div class="item-qty">Quantity: {{ $item->qty }}</div>
                        </div>
                        <div class="item-price">
                            ₹{{ number_format($item->price * $item->qty) }}
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Delivery Information -->
            <div class="delivery-info">
                <h4>📦 Delivery Information</h4>
                @php
                    $address = json_decode($order->shipping_address);
                @endphp
                <p><strong>{{ $address->full_name }}</strong></p>
                <p>{{ $address->address_line1 }}</p>
                @if(!empty($address->address_line2))
                    <p>{{ $address->address_line2 }}</p>
                @endif
                <p>{{ $address->city }}, {{ $address->state }} - {{ $address->postal_code }}</p>
                <p>Phone: {{ $address->phone }}</p>
                <p style="margin-top: 10px;">
                    <strong>Estimated Delivery:</strong> 
                    {{ now()->addDays(5)->format('M d, Y') }} - {{ now()->addDays(7)->format('M d, Y') }}
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="{{ route('customer.order') }}" class="btn btn-primary">
                    View Order Details
                </a>
                <a href="{{ route('home') }}" class="btn btn-secondary">
                    Continue Shopping
                </a>
            </div>

            <!-- Social Share -->
            <div class="social-share">
                <p>Share your purchase with friends!</p>
                <div class="social-icons">
                    <div class="social-icon whatsapp" onclick="shareWhatsApp()">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                        </svg>
                    </div>
                    <div class="social-icon twitter" onclick="shareTwitter()">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                    </div>
                    <div class="social-icon facebook" onclick="shareFacebook()">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function shareWhatsApp() {
    const text = "I just ordered from Bigno Cycles! Order #{{ $order->id }}";
    const url = `https://wa.me/?text=${encodeURIComponent(text)}`;
    window.open(url, '_blank');
}

function shareTwitter() {
    const text = "Just placed an order on Bigno Cycles! 🚴‍♂️";
    const url = `https://twitter.com/intent/tweet?text=${encodeURIComponent(text)}`;
    window.open(url, '_blank');
}

function shareFacebook() {
    const url = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(window.location.href)}`;
    window.open(url, '_blank');
}

// Optional: Confetti effect
setTimeout(() => {
    if (typeof confetti !== 'undefined') {
        confetti({
            particleCount: 100,
            spread: 70,
            origin: { y: 0.6 }
        });
    }
}, 500);
</script>