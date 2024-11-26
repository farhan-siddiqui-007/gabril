<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Work Around | Email Verification</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h1 {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        p {
            font-size: 16px;
            color: #7f8c8d;
            margin-bottom: 10px;
            line-height: 1.6;
        }
        .verification-code {
            display: inline-block;
            background-color: #3498db;
            color: #ffffff;
            font-size: 22px;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 5px;
            margin-top: 20px;
            text-decoration: none;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #95a5a6;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Verify Your Work Around Account</h1>
        <p>We received a request to verify your account. To complete the process, please use the following code:</p>
        <p class="verification-code">{{ $code }}</p>
        <p>Please note that this code is valid for <strong>one hour</strong> from the time this email was sent.</p>
        <p>If you did not request this verification, please ignore this email.</p>
        <div class="footer">
            <p>Thank you for using Work Around!</p>
        </div>
    </div>
</body>
</html>
