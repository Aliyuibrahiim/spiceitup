<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Receipt - {{ $order->order_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .order-info, .customer-info {
            width: 48%;
            display: inline-block;
            vertical-align: top;
        }
        .order-info { text-align: left; }
        .customer-info { text-align: right; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border-bottom: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
        }
        .text-right { text-align: right; }
        .total-row {
            font-weight: bold;
            font-size: 16px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>SpiceItUp</h1>
        <p>Order Receipt</p>
    </div>

    <div>
        <div class="order-info">
            <strong>Order Number:</strong> {{ $order->order_number }}<br>
            <strong>Date:</strong> {{ $order->created_at->format('M d, Y') }}<br>
            <strong>Status:</strong> {{ ucfirst($order->status) }}
        </div>
        <div class="customer-info">
            <strong>Billed To:</strong><br>
            {{ $order->shipping_address['name'] ?? 'Customer' }}<br>
            {{ $order->shipping_address['address'] ?? '' }}<br>
            {{ $order->shipping_address['city'] ?? '' }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Price</th>
                <th>Qty</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name ?? 'Unknown Product' }}</td>
                <td>₦{{ number_format($item->price, 2) }}</td>
                <td>{{ $item->quantity }}</td>
                <td class="text-right">₦{{ number_format($item->price * $item->quantity, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="3" class="text-right">Total Amount:</td>
                <td class="text-right">₦{{ number_format($order->total_amount, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Thank you for shopping with SpiceItUp!</p>
    </div>

</body>
</html>
