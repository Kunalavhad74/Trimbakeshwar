<?php
// donation_pending.php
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
    <title>Donation Pending Verification - Trimbakeshwar Temple</title>
    
    <style>
        :root {
            --gold: #DAA520;
            --warning: #ffc107;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #1a0a00 0%, #2d1a0f 100%);
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .pending-container {
            text-align: center;
            background: rgba(255,255,255,0.05);
            padding: 50px;
            border-radius: 20px;
            border: 2px solid var(--warning);
            max-width: 700px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        .pending-icon {
            font-size: 5rem;
            color: var(--warning);
            margin-bottom: 20px;
        }
        
        .donation-id {
            background: rgba(255,193,7,0.2);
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
        
        .verification-steps {
            background: rgba(0,0,0,0.3);
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
        }
        
        .step {
            display: flex;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .step-number {
            background: var(--warning);
            color: black;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
            flex-shrink: 0;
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
        
        .important-note {
            background: rgba(255,193,7,0.1);
            border: 1px solid rgba(255,193,7,0.3);
            border-radius: 10px;
            padding: 15px;
            margin: 20px 0;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="pending-container">
        <div class="pending-icon">⏳</div>
        <h1 style="color: var(--warning); margin-bottom: 10px;">Donation Pending Verification</h1>
        <p>Your donation has been received and is awaiting verification.</p>
        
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
                <span>Status:</span>
                <span style="color: var(--warning); font-weight: 600;">Pending Verification</span>
            </div>
        </div>
        <?php else: ?>
        <div class="donation-id">
            Donation ID: <?php echo htmlspecialchars($donationId); ?>
        </div>
        <?php endif; ?>
        
        <div class="important-note">
            <h4 style="color: var(--warning); margin-bottom: 10px;"><i class="fas fa-exclamation-triangle"></i> Important</h4>
            <p style="color: rgba(255,255,255,0.8); margin-bottom: 10px;">
                Your donation will only be confirmed after our team verifies the payment 
                has been received in our bank account.
            </p>
            <ul style="color: rgba(255,255,255,0.8); padding-left: 20px; margin: 0;">
                <li>Please keep your transaction reference/UTR number</li>
                <li>Verification usually takes 24-48 hours</li>
                <li>You will receive email confirmation once verified</li>
                <li>80G certificate will be issued after verification</li>
            </ul>
        </div>
        
        <div class="verification-steps">
            <h4 style="color: var(--gold); margin-bottom: 15px;">Verification Process</h4>
            <div class="step">
                <div class="step-number">1</div>
                <div>
                    <div style="font-weight: 600; color: var(--gold);">Payment Received</div>
                    <div style="color: rgba(255,255,255,0.8); font-size: 0.9rem;">
                        We have received your payment request
                    </div>
                </div>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <div>
                    <div style="font-weight: 600; color: rgba(255,255,255,0.6);">Bank Verification</div>
                    <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">
                        Our team checks bank statement for payment confirmation
                    </div>
                </div>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <div>
                    <div style="font-weight: 600; color: rgba(255,255,255,0.6);">Confirmation</div>
                    <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">
                        You receive email and 80G certificate
                    </div>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 30px; padding: 20px; background: rgba(0,100,0,0.1); border-radius: 10px;">
            <h4 style="color: #28a745; margin-bottom: 10px;"><i class="fas fa-question-circle"></i> Need Help?</h4>
            <p style="color: rgba(255,255,255,0.8); margin-bottom: 10px;">
                For payment verification queries, please contact:
            </p>
            <div style="color: rgba(255,255,255,0.8);">
                <div><i class="fas fa-phone"></i> +91-253-XXXXXXX</div>
                <div><i class="fas fa-envelope"></i> donations@trimbakeshwar.org</div>
                <div>Please mention your Donation ID in all communications</div>
            </div>
        </div>
        
        <div class="actions">
            <a href="darshan.php" class="btn btn-primary">Back to Dashboard</a>
            <a href="check_status.php?id=<?php echo $donationId; ?>" class="btn btn-secondary">Check Status</a>
            <a href="#" class="btn btn-secondary" onclick="window.print()">Print Details</a>
        </div>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
            <p style="font-size: 0.9rem; color: rgba(255,255,255,0.6);">
                ॐ नमः शिवाय<br>
                Thank you for your patience and generous contribution
            </p>
        </div>
    </div>
</body>
</html>