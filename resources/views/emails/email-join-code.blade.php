<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Work Around | Join Group Invitation</title>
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
            padding: 30px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h1 {
            font-size: 26px;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        p {
            font-size: 16px;
            color: #7f8c8d;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        .cta {
            display: inline-block;
            background-color: #3498db;
            color: #ffffff;
            font-size: 18px;
            font-weight: bold;
            padding: 12px 25px;
            border-radius: 5px;
            margin-top: 20px;
            text-decoration: none;
        }
        .cta:hover {
            background-color: #2980b9;
        }
        .verification-code {
            display: block;
            background-color: #ecf0f1;
            color: #34495e;
            font-size: 20px;
            font-weight: bold;
            padding: 10px;
            margin: 20px 0;
            border-radius: 5px;
            word-wrap: break-word;
            border: 1px solid #bdc3c7;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #95a5a6;
        }
        .footer p {
            margin: 0;
        }
        .footer a {
            color: #3498db;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>You’re Invited to Join the Work Around Group!</h1>
        <p>Hello,</p>
        <p>You have been invited to join the <strong>{{ $groupName }}</strong> group on Work Around!</p>
        {{-- <a href="{{ $code }}" class="cta">Join Group</a> --}}

        <p>Group Code for join request:</p>
        <div class="verification-code">{{ $code }}</div>

        <div class="footer">
            <p>Thank you for choosing Work Around!</p>
        </div>
    </div>
</body>
</html>
