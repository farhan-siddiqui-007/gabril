<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Subscription Invoice</title>
</head>

<body style="margin:0; padding:0; background-color:#f4f4f4; font-family: Arial, sans-serif;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#f4f4f4" style="padding:20px 0;">
        <tr>
            <td align="center">
                <table width="700" border="0" cellspacing="0" cellpadding="0" bgcolor="#ffffff"
                       style="border:1px solid #ddd; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">

                    <!-- Header -->
                    <tr>
                        <td align="left" bgcolor="#F4F4F4"
                            style="padding:15px; border-top-left-radius:8px; border-top-right-radius:8px;">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td valign="middle">
                                        <img src="https://stage523.yourdesigndemo.net/assets/media/logo-icon.png" alt="Logo" width="50" style="display:block;">
                                    </td>
                                    <td valign="middle" align="right" style="font-size:14px; color:#333;">
                                        <h2 style="margin:0; font-size:22px; font-weight:bold;">INVOICE</h2>
                                        <p style="margin:2px 0; font-size:12px;"><strong>Invoice No:</strong> #{{ $invoice }}</p>
                                        <p style="margin:2px 0; font-size:12px;"><strong>Date:</strong> {{ \Carbon\Carbon::parse($date)->format('d M Y') }}</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Customer Information -->
                    <tr>
                        <td style="padding:20px; font-size:14px; color:#333; border-bottom:1px solid #ddd;">
                            <h3 style="margin:0 0 10px; font-size:16px;">Customer Information</h3>
                            <p style="margin:5px 0;"><strong>Name:</strong> {{ $user->name }}</p>
                            <p style="margin:5px 0;"><strong>Email:</strong> {{ $user->email }}</p>
                            <p style="margin:5px 0;"><strong>Phone:</strong> {{ $user->phone }}</p>
                        </td>
                    </tr>

                    <!-- Invoice Table -->
                    <tr>
                        <td style="padding:20px;">
                            <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border-collapse: collapse;">
                                <thead>
                                    <tr style="background:#f9f9f9;">
                                        <th align="left" style="border:1px solid #ddd; padding:10px; font-size:14px;">Plan</th>
                                        <th align="left" style="border:1px solid #ddd; padding:10px; font-size:14px;">Expiry</th>
                                        <th align="left" style="border:1px solid #ddd; padding:10px; font-size:14px;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="border:1px solid #ddd; padding:10px; font-size:14px;">{{ $plan }}</td>
                                        <td style="border:1px solid #ddd; padding:10px; font-size:14px;">{{ $expairy }}</td>
                                        <td style="border:1px solid #ddd; padding:10px; font-size:14px;">{{ $currency . $amount }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="padding:20px; font-size:14px; font-weight:bold; color:#333;">
                            <p style="margin:0;">Thank you for your business!</p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
