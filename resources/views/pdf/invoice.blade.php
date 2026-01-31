<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Invoice - {{ $order['id'] }}</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            color: #333;
            line-height: 1.6;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #10B981;
            padding-bottom: 10px;
        }

        .header h1 {
            color: #10B981;
            margin: 0;
        }

        .info {
            margin-bottom: 30px;
        }

        .info table {
            width: 100%;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .items th {
            background: #f3f4f6;
            text-align: left;
            padding: 10px;
            border: 1px solid #e5e7eb;
        }

        .items td {
            padding: 10px;
            border: 1px solid #e5e7eb;
        }

        .total {
            text-align: right;
            font-size: 1.2rem;
            font-weight: bold;
            color: #10B981;
        }

        .footer {
            text-align: center;
            margin-top: 50px;
            font-size: 0.8rem;
            color: #6b7280;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>FreshFoodTastic Marketplace</h1>
        <p>Your Daily Dose of Freshness</p>
    </div>

    <div class="info">
        <table>
            <tr>
                <td>
                    <strong>Order ID:</strong> {{ $order['id'] }}<br>
                    <strong>Date:</strong> {{ $order['date'] }}
                </td>
                <td style="text-align: right;">
                    <strong>Customer:</strong> {{ $order['customer_name'] }}<br>
                    <strong>Email:</strong> {{ $order['customer_email'] }}
                </td>
            </tr>
        </table>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order['items'] as $item)
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ number_format($item['price'], 2) }}€</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>{{ number_format($item['price'] * $item['quantity'], 2) }}€</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total Amount: {{ number_format($order['total'], 2) }}€
    </div>

    <div class="footer">
        Thank you for choosing FreshFoodTastic! We hope to see you again soon.<br>
        &copy; {{ date('Y') }} FreshFoodTastic. All rights reserved.
    </div>
</body>

</html>