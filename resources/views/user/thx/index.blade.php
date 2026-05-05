<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #fef3c7 0%, #fed7aa 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .thankyou-card {
            background: white;
            border-radius: 32px;
            max-width: 500px;
            text-align: center;
            padding: 48px 32px;
            animation: fadeInUp 0.5s ease-out;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .success-icon {
            width: 80px; height: 80px;
            background: linear-gradient(135deg, #a04100 0%, #ff6b00 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }
        .success-icon i { font-size: 40px; color: white; }
        h1 { font-size: 28px; font-weight: 700; color: #1f2937; margin-bottom: 12px; }
        p { color: #6b7280; margin-bottom: 32px; }
        .btn-rate-again {
            display: inline-block;
            padding: 12px 32px;
            background: linear-gradient(135deg, #a04100 0%, #ff6b00 100%);
            color: white;
            text-decoration: none;
            border-radius: 40px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-rate-again:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(160, 65, 0, 0.4);
        }
        .btn-rate-again i { margin-right: 8px; }
    </style>
</head>
<body>
    <div class="thankyou-card">
        <div class="success-icon"><i class="fas fa-check"></i></div>
        <h1>Thank You!</h1>
        <p>Your feedback has been submitted successfully. We appreciate your time and valuable input to help improve our campus services.</p>
        <a href="{{ route('user.rating') }}" class="btn-rate-again"><i class="fas fa-star"></i> Rate Another Unit</a>
    </div>
</body>
</html>
