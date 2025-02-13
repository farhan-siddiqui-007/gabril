<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Invoice</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #F4F4F4;
        }

        .container {
            max-width: 700px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo img {
            width: 100px;
        }

        h1 {
            text-align: center;
            font-size: 26px;
            color: #2C3E50;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .invoice-table th,
        .invoice-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .invoice-table th {
            background-color: #F8F8F8;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #95A5A6;
        }

        .footer a {
            color: inherit;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="logo">
            <img src="https://stage523.yourdesigndemo.net/assets/media/logo-icon.png" alt="Work Around">
        </div>
        <h1>Subscription Invoice</h1>
        <p style="text-align:center;">Thank You for Your Purchase, Your subscription has been successfully activated.</p>
        <table class="invoice-table">
            <tr>
                <th>Customer Name</th>
                <td>{{ $username }}</td>
            </tr>
            <tr>
                <th>Organization Name</th>
                <td>{{ $organization_name }}</td>
            </tr>
            <tr>
                <th>Subscription Plan</th>
                <td>{{ $plan_name }}</td>
            </tr>
            <tr>
                <th>Transaction ID</th>
                <td>{{ $invoice }}</td>
            </tr>
            <tr>
                <th>Amount Paid</th>
                <td>{{ $amount }} {{ $currency }}</td>
            </tr>
            <tr>
                <th>Expiry & Next Billing Date</th>
                <td>{{ $expairy }}</td>
            </tr>
        </table>
        <p style="text-align:center; margin-top:20px;">If you have any questions regarding your subscription, feel free
            to contact our support team.</p>
        <hr>
        <p class="footer">&copy; 2025 | <a href="{{ env('APP_FRONT_URL', '#') }}">Work Around</a></p>
    </div>
</body>

</html>
