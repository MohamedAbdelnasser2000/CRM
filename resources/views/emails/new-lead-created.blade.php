<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Lead Registered</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            direction: ltr;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
            padding: 30px 20px;
            text-align: center;
            position: relative;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .header p {
            margin: 10px 0 0;
            opacity: 0.9;
        }
        .logo-img {
            max-height: 50px;
            margin-bottom: 10px;
        }
        .content {
            padding: 30px;
            color: #333;
        }
        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
        }
        .card {
            background-color: #f1f5f9;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #3b82f6;
        }
        .card h3 {
            margin-top: 0;
            color: #1e3a8a;
        }
        .details {
            margin: 15px 0;
        }
        .details p {
            margin: 8px 0;
            font-size: 16px;
        }
        .label {
            font-weight: bold;
            color: #1e3a8a;
            display: inline-block;
            width: 120px;
        }
        .action-button {
            display: inline-block;
            background-color: #1e3a8a;
            color: white !important;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: 600;
            margin-top: 20px;
            transition: background-color 0.3s;
        }
        .action-button:hover {
            background-color: #1a2f70;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
            font-size: 14px;
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }
        .logo-placeholder {
            font-weight: bold;
            font-size: 20px;
            margin-bottom: 5px;
        }
        .gradient-text {
            font-size: 72px;
            font-weight: bold;
            background: linear-gradient(90deg, #e74c3c, #f39c12, #2ecc71, #3498db, #9b59b6, #1abc9c, #e67e22);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>👤 New Lead Registered!</h1>
            <p>{{ $appName }}</p>
        </div>

        <div class="content">
            <p class="greeting">Hello {{ $recipientName }},</p>
            <p>A new lead has been registered for a course. Here are the details:</p>

            <div class="card">
                <h3>{{ $courseTitle }}</h3>
                <div class="details">
                    <p><span class="label">Student Name:</span> {{ $studentName }}</p>
                    <p><span class="label">Email:</span> {{ $email }}</p>
                    <p><span class="label">Phone:</span> {{ $phone }}</p>
                </div>
            </div>

            <a href="{{ $viewUrl }}" class="action-button">View Lead</a>
        </div>

        <div class="footer">
            <div class="logo">
                <p class="gradient-text">ENSKIPA</p>
            </div>


            <p>&copy; {{ date('Y') }} All rights reserved.</p>
            <p>This is an automated email, please do not reply.</p>
        </div>
    </div>
</body>
</html>