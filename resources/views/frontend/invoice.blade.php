<!DOCTYPE html>
<html>

<head>
    <title>Invoice - {{ $order->unique_id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f7f9fc;
            color: #333;
        }

        .invoice-container {
            background: #fff;
            border-radius: 10px;
            padding: 25px;
            max-width: 900px;
            margin: auto;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #eee;
            padding-bottom: 15px;
        }

        .header img.logo {
            max-height: 70px;
        }

        .company-info {
            font-size: 13px;
            line-height: 1.5;
        }

        .company-info a {
            color: #2c3e50;
            text-decoration: none;
        }

        /* Payment Status */
        .payment-status {
            position: absolute;
            top: 30px;
            right: 30px;
            max-width: 120px;
        }

        /* Title */
        h2 {
            text-align: center;
            margin-top: 8px;
            margin-bottom: 8px;
            color: #2c3e50;
            font-size: 18px;
            letter-spacing: 1px;
        }

        /* Customer & Order Info */
        .details {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
            gap: 20px;
            flex-wrap: wrap;
        }

        .details .box {
            flex: 1;
            background: #f9fafc;
            border: 1px solid #e3e6eb;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .info-header {
            background: #2c3e50;
            color: #fff;
            padding: 10px 14px;
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-body {
            padding: 12px 15px;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
        }

        .info-body p {
            margin: 6px 0;
        }

        /* Footer */
        .footer {
            margin-top: 40px;
            border-top: 2px solid #eee;
            padding-top: 15px;
            text-align: center;
            font-size: 12px;
            color: #555;
        }
    </style>
</head>

<body>
    <div class="invoice-container">

        <!-- Payment Status Image -->
        @if ($order->payment_status === 'paid')
            <img class="payment-status" src="{{ public_path('assets/img/paid.png') }}" alt="Paid">
        @else
            <img class="payment-status" src="{{ public_path('assets/img/due.jpg') }}" alt="Due">
        @endif

        <!-- Header -->
        <div class="header">
            <img class="logo" src="{{ public_path('frontend/assets/images/logo.webp') }}" alt="Tripsheree Logo">

            <div class="company-info">
                3rd floor, Irving Rishta, Link Road, Gulshan, Dhaka-1212, Bangladesh <br>
                <a href="tel:01896315155">01896-315155</a> <br>
                <a href="mailto:support@tripsheree.com">support@tripsheree.com</a> <br>
                <a href="https://tripsheree.com">tripsheree.com</a> <br>
                <a href="https://www.linkedin.com/company/tripsheree/">LinkedIn</a>
            </div>
        </div>

        <!-- Title -->
        <h2>Invoice</h2>

        <!-- Customer & Order Info -->
        <div class="details">
            <!-- Customer Info -->
            <div class="box">
                <div class="info-header">Customer Information</div>
                <div class="info-body">
                    <p><strong>Name:</strong> {{ $order->name }}</p>
                    <p><strong>Email:</strong> {{ $order->email }}</p>
                    <p><strong>Phone:</strong> {{ $order->phone }}</p>
                    <p><strong>Address:</strong> {{ $order->address }}</p>
                    <p><strong>City:</strong> {{ $order->city }}</p>
                </div>
            </div>

            <!-- Order Info -->
            <!-- Order Info -->
            <div class="box">
                <div class="info-header">Order Information</div>
                <div class="info-body">
                    <p><strong>Order ID:</strong> {{ $order->unique_id }}</p>
                    <p><strong>Package:</strong> {{ $order->title }}</p>
                    <p><strong>Persons:</strong> {{ $order->persons }}</p> <!-- Added this line -->
                    <p><strong>Total:</strong> {{ number_format($order->total, 2) }}</p>
                    <p><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}</p>
                    <p><strong>Status:</strong> {{ ucfirst($order->payment_status) }}</p>
                </div>
            </div>

        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Welcome to Tripsheree, explore beyond boundaries. ✈️<br>
                We provide Air-Tickets · Tour Packages · Visa Processing · Medical Visa & Doctors Appointments · Hotel
                Booking · Umrah</p>
        </div>
    </div>
</body>

</html>
