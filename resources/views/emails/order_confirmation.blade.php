<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: 'Tajawal', Arial, sans-serif;
            direction: ltr;
            text-align: left;
            background-color: #f5f7fa;
            margin: 0;
            padding: 0;
            color: #333;
            line-height: 1.6;
        }
        .email-container {
            max-width: 650px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .header {
            background-color: #f0a507;
            color: white;
            padding: 25px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }
        .content {
            padding: 30px;
        }
        .content p {
            margin: 12px 0;
        }
        .content strong {
            color: #2c3e50;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 18px;
            text-align: center;
            font-size: 13px;
            color: #666;
            border-top: 1px solid #eee;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f0f0f0;
            font-weight: 600;
        }
        img {
            max-width: 40px;
            height: auto;
            border-radius: 6px;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
            color: #fff;
            text-transform: capitalize;
        }
        .status-pending { background-color: #ffc107; color: #212529; }
        .status-paid { background-color: #28a745; }
        .status-shipped { background-color: #17a2b8; }
        .status-cancelled { background-color: #dc3545; }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Your Order Has Been Received!</h1>
        </div>

        <div class="content">
            <p>Hello <strong>{{ $order->customer->username ?? 'Valued Customer' }}</strong>,</p>
            <p>Thank you for your order from <strong>AES - Graduation T-Shirt Designs</strong>. Your order has been successfully received and will be processed shortly.</p>

            <h3>Order Details:</h3>
            <table>
                <tr>
                    <th>Order Number</th>
                    <td>{{ $order->order_number }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <span class="status-badge status-{{ $order->status }}">
                            {{ __('admin.statuses.' . $order->status) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <th>Total Amount</th>
                    <td>{{ number_format($order->total_price, 2) }} EGP</td>
                </tr>
                <tr>
                    <th>Payment Method</th>
                    <td>{{ __('admin.payment_methods.' . $order->payment_method) }}</td>
                </tr>
                <tr>
                    <th>Order Date</th>
                    <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                </tr>
                <tr>
                    <th>Phone Number</th>
                    <td>{{ $order->shipping_phone }}</td>
                </tr>
                <tr>
                    <th>subcategory</th>
                    <td>{{ $order->customer?->subcategory?->name ?? '—' }}</td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td>{{ $order->shipping_address }}, {{ $order->shipping_city }}</td>
                </tr>
                @if($order->notes)
                <tr>
                    <th>Notes</th>
                    <td>{{ $order->notes }}</td>
                </tr>
                @endif
            </table>

            <h3>Ordered Products:</h3>
            @if($order->orderItems->isNotEmpty())
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Image</th>
                            <th>Size</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderItems as $item)
                            <tr>
                                <td>{{ $item->item->name ?? 'Unknown Product' }}</td>
                                <td>
                                    @if($item->item?->image)
                                        <img src="{{ asset('storage/products/' . $item->item->image) }}" alt="{{ $item->item->name ?? '' }}">
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $item->itemSize?->size ?? '—' }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->price, 2) }} EGP</td>
                                <td>{{ number_format($item->total, 2) }} EGP</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="5" style="text-align: right;">Grand Total:</th>
                            <th>{{ number_format($order->total_price, 2) }} EGP</th>
                        </tr>
                    </tfoot>
                </table>
            @else
                <p style="color: #e74c3c;">No products are associated with this order.</p>
            @endif

            <p style="margin-top: 20px;">
                You can track your order status through your account on our website.<br>
                Thank you for trusting us!
            </p>
        </div>

        <div class="footer">
            <p>AES Team | Graduation T-Shirt Designs</p>
        </div>
    </div>
</body>
</html>