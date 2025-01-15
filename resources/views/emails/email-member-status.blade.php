<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Work Around | Join Group invitation</title>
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
    <div style="max-width: 700px;margin: 0 auto;padding: 20px;text-align:center;font-size:14px">
        <div style="width: 100px;margin:0 auto">
            <img src="https://stage523.yourdesigndemo.net/assets/media/logo-icon.png" alt="" style="width: 100%;height: 100%;">
        </div>
        <p>Your request has been updated! </p>
        <p>Your request to join the group: {{ $groupName }} has been Approved.</p>
        <p class="highlight" style="width:fit-content;margin:20px auto;background-color: #000;color: #fff;padding: 5px 15px;font-size:20px; text-align: center;border-radius: 5px;">123456</p>
        <p>Thank you for using Work Around!</p>
        <hr>
        <p>&copy; copyright 2025 | <a href="#" style="color:inherit;text-decoration:none">Workaround</a></p>
    </div>
    <div class="container">
        <h1>You are invited to join the Work Around group! </h1>
        <p>Click the link below to join and register in group: {{ $groupName }}</p>
        <a href="{{ $inviteLink }}">{{ $inviteLink }}</a>
        <div class="footer">
            <p>Thank you for using Work Around!</p>
        </div>
    </div>
</body>
</html>
