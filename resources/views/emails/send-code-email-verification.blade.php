<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Work Around | Email Verification Request</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            color: #333;
        }
        p {
            margin-bottom: 10px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>We have received your request to verify your account</h1>
        <p>You can use the following code to verify your account:</p>
        <p><strong>{{ $code }}</strong></p>
        <p>The allowed duration of the code is one hour from the time the message was sent</p>
    </div>
</body>
</html>
