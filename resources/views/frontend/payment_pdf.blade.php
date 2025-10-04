<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->unique_id }}</title>
    <style>
        body { font-family: sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .details { margin-bottom: 20px; }
        .details th, .details td { padding: 5px; text-align: left; }
        .total { font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Invoice</h2>
    </div>

    <table class="details">
        <tr>
            <th>Order ID:</th>
            <td>{{ $order->unique_id }}</td>
        </tr>
        <tr>
            <th>Package:</th>
            <td>{{ $order->title }}</td>
        </tr>
        <tr>
            <th>Name:</th>
            <td>{{ $order->name }}</td>
        </tr>
        <tr>
            <th>Email:</th>
            <td>{{ $order->email }}</td>
        </tr>
        <tr>
            <th>Phone:</th>
            <td>{{ $order->phone }}</td>
        </tr>
        <tr>
            <th>Address:</th>
            <td>{{ $order->address }}, {{ $order->city }} - {{ $order->zip }}</td>
        </tr>
        <tr>
            <th>Total:</th>
            <td>{{ number_format($order->total, 2) }} BDT</td>
        </tr>
        <tr>
            <th>Payment Method:</th>
            <td>{{ strtoupper($order->payment_method) }}</td>
        </tr>
    </table>

    <p>Thank you for your order!</p>
</body>
</html>
