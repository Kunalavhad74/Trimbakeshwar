<?php
require_once 'config.php';
$reason = $_GET['reason'] ?? 'payment_failed';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed - Trimbakeshwar Temple</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        
        .error-icon {
            font-size: 80px;
            color: #dc2626;
            margin-bottom: 20px;
        }
        
        h1 {
            color: #dc2626;
            margin-bottom: 10px;
        }
        
        .btn {
            background: #4f46e5;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
            text-decoration: none;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-icon">✗</div>
        <h1>Payment Failed</h1>
        
        <?php if ($reason == 'user_cancelled'): ?>
            <p>You cancelled the payment. No amount was deducted from your account.</p>
        <?php else: ?>
            <p>The payment could not be processed. Please try again or use another payment method.</p>
        <?php endif; ?>
        
        <a href="donate.php" class="btn">Try Again</a>
        <a href="index.php" class="btn" style="background: #6b7280; margin-left: 10px;">Back to Home</a>
    </div>
</body>
</html>