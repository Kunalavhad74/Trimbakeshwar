<?php
// donation_success.php
session_start();

/* ---------- DATABASE CONFIG ---------- */
define('DB_HOST', 'localhost');
define('DB_NAME', 'trimbakeshwar');
define('DB_USER', 'root');
define('DB_PASS', '');

/* ---------- CONNECT DATABASE ---------- */
try {
    $db = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$donationId = $_GET['id'] ?? '';

// Fetch donation details
$donation = null;
if($donationId) {
    $stmt = $db->prepare("SELECT * FROM donations WHERE donation_id = ?");
    $stmt->execute([$donationId]);
    $donation = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Successful - Trimbakeshwar Temple</title>
    
    <style>
        :root {
            --gold: #DAA520;
            --success: #28a745;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1a0a00 0%, #2d1a0f 100%);
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .success-container {
            text-align: center;
            background: rgba(255,255,255,0.05);
            padding: 50px;
            border-radius: 20px;
            border: 2px solid var(--gold);
            max-width: 600px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        .success-icon {
            font-size: 5rem;
            color: var(--success);
            margin-bottom: 20px;
        }
        
        .donation-id {
            background: rgba(218,165,32,0.2);
            padding: 10px 20px;
            border-radius: 10px;
            display: inline-block;
            margin: 20px 0;
            font-family: monospace;
        }
        
        .donation-details {
            background: rgba(139,0,0,0.1);
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
        }
        
        .detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .detail-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .actions {
            margin-top: 30px;
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: var(--gold);
            color: black;
        }
        
        .btn-secondary {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">✅</div>
        <h1 style="color: var(--gold); margin-bottom: 10px;">Donation Successful!</h1>
        <p>Thank you for your generous contribution to Trimbakeshwar Temple.</p>
        
        <?php if($donation): ?>
        <div class="donation-details">
            <div class="detail-item">
                <span>Donation ID:</span>
                <span style="color: var(--gold); font-weight: 600;"><?php echo htmlspecialchars($donation['donation_id']); ?></span>
            </div>
            <div class="detail-item">
                <span>Name:</span>
                <span><?php echo htmlspecialchars($donation['donor_name']); ?></span>
            </div>
            <div class="detail-item">
                <span>Amount:</span>
                <span style="color: var(--gold); font-weight: 600; font-size: 1.2rem;">
                    ₹ <?php echo number_format($donation['amount']); ?>
                </span>
            </div>
            <div class="detail-item">
                <span>Category:</span>
                <span><?php echo htmlspecialchars($donation['category']); ?></span>
            </div>
            <div class="detail-item">
                <span>Payment Method:</span>
                <span><?php echo htmlspecialchars($donation['payment_method']); ?></span>
            </div>
            <div class="detail-item">
                <span>Date:</span>
                <span><?php echo date('d/m/Y', strtotime($donation['created_at'])); ?></span>
            </div>
        </div>
        <?php else: ?>
        <div class="donation-id">
            Donation ID: <?php echo htmlspecialchars($donationId); ?>
        </div>
        <?php endif; ?>
        
        <p style="margin: 20px 0; color: rgba(255,255,255,0.8);">
            A confirmation email has been sent to your registered email address.<br>
            80G tax exemption certificate will be emailed within 7 working days.
        </p>
        
        <div class="actions">
            <a href="darshan.php" class="btn btn-primary">Back to Dashboard</a>
            <a href="#" class="btn btn-secondary">Download Receipt</a>
            <a href="#" class="btn btn-secondary">Make Another Donation</a>
        </div>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
            <p style="font-size: 0.9rem; color: rgba(255,255,255,0.6);">
                ॐ नमः शिवाय<br>
                May Lord Shiva bless you with happiness and prosperity
            </p>
        </div>
    </div>
</body>
</html>