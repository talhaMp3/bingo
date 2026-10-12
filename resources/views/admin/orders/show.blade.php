<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #4 - Bingo Cycle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                margin: 0;
            }
        }

        .invoice-header {
            border-bottom: 2px solid #dee2e6;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .invoice-table th {
            background-color: #f8f9fa;
        }
    </style>
</head>

<body>
    <div class="container mt-4 mb-4">
        <!-- Header -->
        <div class="row invoice-header">
            <div class="col-md-6">
                <h1 class="text-primary">BINGO CYCLE</h1>
                <p class="text-muted">
                    123 Cycle Street<br>
                    Mumbai, Maharashtra 400001<br>
                    Phone: +91 98765 43210<br>
                    Email: info@bingocycle.com
                </p>
            </div>
            <div class="col-md-6 text-end">
                <h2>INVOICE</h2>
                <p class="mb-1"><strong>Invoice #:</strong> {{$order->id}}</p>
                <p class="mb-1"><strong>Date:</strong> {{$order->created_at->format('M d, Y')}}</p>
                <p class="mb-1"><strong>Status:</strong>
                    <span>{{$order->status}} </span>
                </p>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="row mb-4">
            <div class="col-md-6">
                <h5>Bill To:</h5>
                <strong>{{$order->customer->full_name}}</strong><br>
                {{$order->customer->email}}<br>
                @if ($order->customer->phone)
                {{$order->customer->phone}} <br>
                @endif
                {{json_decode($order->shipping_address)->phone}}
            </div>
            <div class="col-md-6">
                <h5>Ship To:</h5>
                <strong>{{json_decode($order->shipping_address)->full_name}}</strong><br>
                {{json_decode($order->shipping_address)->address_line1}}<br>{{json_decode($order->shipping_address)->city}},{{json_decode($order->shipping_address)->state}} - {{json_decode($order->shipping_address)->postal_code}}<br>
                {{json_decode($order->shipping_address)->country}}
            </div>
        </div>

        <!-- Order Items -->
        <div class="table-responsive mb-4">
            <table class="table table-bordered invoice-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($order->orderItems as $item)
                    <tr>
                        @if (isset($item->product_id) && isset($item->variant_id))
                        <td>{{ $item->product->name }} - {{ $item->variant->variant_name }}</td>
                        @elseif ($item->product_id)
                        <td>{{ $item->product->name }}</td>
                        @endif
                        @if (isset($item->product_id) && isset($item->variant_id))
                        <td>{{ $item->variant->discount_price }}</td>
                        @elseif ($item->product_id)
                        <td>₹{{ $item->product->discount_price }}</td>
                        @endif
                        <td>{{ $item->qty }}</td>
                        <td>₹{{ number_format($order->total_amount, 2) }}</td>
                    </tr>
                    @endforeach
                    
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Total Amount:</strong></td>
                        <td><strong>₹{{ number_format($order->total_amount, 2) }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Payment Info -->
        <div class="row">
            <div class="col-md-6">
                <h5>Payment Information</h5>
                <p>
                    <strong>Method:</strong> {{ $order->payment_method }}<br>
                    <strong>Status:</strong>
                    <span> {{$order->payment_status}} </span>

                    <br>
                    <strong>Transaction ID:</strong> {{$order->payment->transaction_id ?? 'N/A'}}
                </p>
            </div>
            <div class="col-md-6 text-end">
                <div class="border p-3">
                    <h5>Thank you for your business!</h5>
                    <p class="text-muted mb-0">Bingo Cycle Team</p>
                </div>
            </div>
        </div>

        <!-- Print Button -->
        <div class="row mt-4 no-print">
            <div class="col-12 text-center">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="bi bi-printer"></i> Print Invoice
                </button>
                <button onclick="window.close()" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Close
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>