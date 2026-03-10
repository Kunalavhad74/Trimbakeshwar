<?php
// donation_form.php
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

// Get parameters from URL
$category = isset($_GET['category']) ? urldecode($_GET['category']) : 'General Donation';
$amount = (isset($_GET['amount']) && $_GET['amount'] !== '') ? floatval($_GET['amount']) : 0;

// Check if user is logged in as devotee
$devotee_id = null;
$devotee_name = '';
$devotee_email = '';
$devotee_phone = '';

if(isset($_SESSION['devotee_id'])) {
    $devotee_id = $_SESSION['devotee_id'];
    // Fetch devotee details
    $stmt = $db->prepare("SELECT full_name, email, phone FROM devotees WHERE id = ?");
    $stmt->execute([$devotee_id]);
    $devotee = $stmt->fetch(PDO::FETCH_ASSOC);
    if($devotee) {
        $devotee_name = $devotee['full_name'];
        $devotee_email = $devotee['email'];
        $devotee_phone = $devotee['phone'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Form - Trimbakeshwar Temple</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700;800&family=Tangerine:wght@700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gold: #DAA520;
            --deep-gold: #B8860B;
            --saffron: #FF8C00;
            --maroon: #800000;
            --holy-red: #8B0000;
            --light: #FFF8E1;
            --dark: #1a0a00;
            --success: #28a745;
            --warning: #ffc107;
            --info: #17a2b8;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1a0a00 0%, #2d1a0f 100%);
            color: var(--light);
            min-height: 100vh;
            padding: 20px;
        }
        
        .donation-container {
            max-width: 800px;
            margin: 50px auto;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            border: 2px solid var(--gold);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .header h1 {
            font-family: 'Tangerine', cursive;
            font-size: 3.5rem;
            color: var(--gold);
            margin-bottom: 10px;
        }
        
        .header p {
            color: rgba(255,255,255,0.8);
        }
        
        .donation-summary {
            background: rgba(139, 0, 0, 0.2);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            border: 1px solid rgba(218, 165, 32, 0.3);
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .summary-item:last-child {
            border-bottom: none;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            color: var(--gold);
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(218, 165, 32, 0.3);
            border-radius: 10px;
            color: white;
            font-size: 1rem;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--gold);
        }
        
        .book-btn {
            background: linear-gradient(135deg, var(--saffron), var(--gold));
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        
        .book-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(218, 165, 32, 0.4);
        }
        
        .back-btn {
            display: inline-block;
            color: var(--gold);
            text-decoration: none;
            margin-top: 20px;
            font-size: 0.9rem;
        }
        
        .back-btn:hover {
            text-decoration: underline;
        }
        
        .payment-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        
        .payment-option {
            background: rgba(255,255,255,0.05);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }
        
        .payment-option:hover {
            border-color: var(--gold);
            background: rgba(218,165,32,0.1);
        }
        
        .payment-option.active {
            border-color: var(--gold);
            background: rgba(218,165,32,0.2);
        }
        
        .amount-buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin: 15px 0;
        }
        
        .amount-btn {
            padding: 12px;
            background: rgba(218,165,32,0.1);
            border: 1px solid rgba(218,165,32,0.3);
            color: white;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .amount-btn:hover {
            background: rgba(218,165,32,0.3);
        }
        
        .amount-btn.active {
            background: var(--gold);
            color: var(--dark);
        }
        
        .login-reminder {
            background: rgba(255,193,7,0.1);
            border: 1px solid rgba(255,193,7,0.3);
            border-radius: 10px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }
        
        .login-reminder a {
            color: var(--gold);
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-reminder a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="donation-container">
        <div class="header">
            <h1>Complete Your Donation</h1>
            <p>Fill in the details below to complete your donation</p>
        </div>
        
        <!-- Donation Summary -->
        <div class="donation-summary">
            <h3 style="color: var(--gold); margin-bottom: 20px;">Donation Summary</h3>
            <div class="summary-item">
                <span>Category:</span>
                <span style="color: var(--gold); font-weight: 600;"><?php echo htmlspecialchars($category); ?></span>
            </div>
            <div class="summary-item">
                <span>Amount:</span>
                <span style="font-size: 1.5rem; color: var(--gold); font-weight: 700;">
                    ₹ <span id="displayAmount"><?php echo number_format($amount); ?></span>
                </span>
            </div>
            <div class="summary-item">
                <span>Tax Benefit:</span>
                <span style="color: var(--success);">80G Certificate Eligible</span>
            </div>
        </div>
        
        <?php if(!isset($_SESSION['devotee_id'])): ?>
        <div class="login-reminder">
            <i class="fas fa-info-circle" style="color: var(--warning); margin-right: 10px;"></i>
            <span>Already have an account? <a href="devotee_login.php?redirect=donation_form.php?category=<?php echo urlencode($category); ?>&amount=<?php echo $amount; ?>">Login</a> to auto-fill your details and track your donations.</span>
        </div>
        <?php endif; ?>
        
        <!-- Donation Form -->
        <form action="process_donation.php" method="POST" id="donationForm">
            <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
            <input type="hidden" name="amount" value="<?php echo htmlspecialchars($amount); ?>" id="donationAmount">
            <?php if($devotee_id): ?>
            <input type="hidden" name="devotee_id" value="<?php echo $devotee_id; ?>">
            <?php endif; ?>
            
            <h3 style="color: var(--gold); margin-bottom: 20px;">Personal Information</h3>
            
            <div class="form-group">
                <label for="fullName">Full Name *</label>
                <input type="text" id="fullName" name="fullName" class="form-control" 
                       value="<?php echo htmlspecialchars($devotee_name); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" class="form-control" 
                       value="<?php echo htmlspecialchars($devotee_email); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number *</label>
                <input type="tel" id="phone" name="phone" class="form-control" 
                       value="<?php echo htmlspecialchars($devotee_phone); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="address">Address (Optional)</label>
                <textarea id="address" name="address" class="form-control" rows="3" placeholder="Your full address..."></textarea>
            </div>
            
            <div class="form-group">
                <label for="pan">PAN Number (For 80G Certificate)</label>
                <input type="text" id="pan" name="pan" class="form-control" placeholder="Optional - Enter your PAN for tax certificate">
                <small style="color: rgba(255,255,255,0.6); font-size: 0.85rem;">Required for 80G tax exemption certificate</small>
            </div>
            
            <div class="form-group">
                <label for="prayer">Special Prayer / Message (Optional)</label>
                <textarea id="prayer" name="prayer" class="form-control" rows="3" placeholder="Your prayer or message..."></textarea>
            </div>
            
            <div style="margin-top: 30px; display: flex; gap: 15px; align-items: center;">
                <h3 style="color: var(--gold); margin-bottom: 0;">Donation Amount:</h3>
                <input type="number" name="custom_amount" id="customAmount" class="form-control" 
                       style="width: 150px;" min="101" value="<?php echo $amount; ?>" 
                       onchange="updateAmount(this.value)">
            </div>
            
            <div class="amount-buttons" style="margin: 20px 0;">
                <?php 
                $quick_amounts = [101, 501, 1100, 2100, 5100];
                foreach($quick_amounts as $quick_amount):
                ?>
                <button type="button" class="amount-btn <?php echo $quick_amount == $amount ? 'active' : ''; ?>" 
                        data-amount="<?php echo $quick_amount; ?>" onclick="updateAmount(<?php echo $quick_amount; ?>)">
                    ₹ <?php echo number_format($quick_amount); ?>
                </button>
                <?php endforeach; ?>
            </div>
            
            <h3 style="color: var(--gold); margin-bottom: 20px; margin-top: 40px;">Payment Method</h3>
            
            <div class="payment-options">
                <div class="payment-option" onclick="selectPayment('upi')">
                    <div style="font-size: 2.5rem; margin-bottom: 10px;">📱</div>
                    <div>UPI / QR Code</div>
                </div>
                <div class="payment-option" onclick="selectPayment('card')">
                    <div style="font-size: 2.5rem; margin-bottom: 10px;">💳</div>
                    <div>Credit/Debit Card</div>
                </div>
                <div class="payment-option" onclick="selectPayment('netbanking')">
                    <div style="font-size: 2.5rem; margin-bottom: 10px;">🏦</div>
                    <div>Net Banking</div>
                </div>
                <div class="payment-option" onclick="selectPayment('wallet')">
                    <div style="font-size: 2.5rem; margin-bottom: 10px;">💰</div>
                    <div>Wallet</div>
                </div>
            </div>
            
            <input type="hidden" name="payment_method" id="paymentMethod" required>
            
            <div id="paymentDetails" style="display: none; margin: 20px 0; padding: 20px; background: rgba(0,0,0,0.3); border-radius: 10px;">
                <!-- Payment details will be shown here -->
            </div>
            
            <div style="margin-top: 30px; padding: 20px; background: rgba(0,100,0,0.1); border-radius: 10px;">
                <h4 style="color: var(--success); margin-bottom: 10px;">
                    <i class="fas fa-check-circle"></i> What happens next?
                </h4>
                <ul style="padding-left: 20px; color: rgba(255,255,255,0.8);">
                    <li>You will receive payment confirmation via email/SMS</li>
                    <li>80G certificate will be emailed within 7 working days</li>
                    <li>Receipt will be available in your account</li>
                    <li>Monthly impact report will be shared</li>
                </ul>
            </div>
            
            <div style="margin-top: 30px; display: flex; gap: 15px;">
                <button type="submit" class="book-btn" id="submitBtn">
                    <i class="fas fa-lock"></i> Proceed to Payment
                </button>
                <a href="darshan.php" class="book-btn" style="background: rgba(255,255,255,0.1); text-align: center; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </form>
    </div>
    
    <script>
        let selectedPaymentMethod = '';
        
        function selectPayment(method) {
            selectedPaymentMethod = method;
            document.getElementById('paymentMethod').value = method;
            
            // Remove active class from all payment options
            document.querySelectorAll('.payment-option').forEach(option => {
                option.classList.remove('active');
            });
            
            // Add active class to selected option
            event.target.closest('.payment-option').classList.add('active');
            
            // Show payment details
            showPaymentDetails(method);
        }
        
        function showPaymentDetails(method) {
            const paymentDetails = document.getElementById('paymentDetails');
            let detailsHTML = '';
            
            switch(method) {
                case 'upi':
                    detailsHTML = `
                        <h4 style="color: var(--gold); margin-bottom: 15px;">UPI Payment Details</h4>
                        <div style="text-align: center;">
                            <div style="padding: 20px; background: white; border-radius: 10px; display: inline-block; margin-bottom: 15px;">
                                <!-- QR Code Placeholder -->
                                <div style="width: 150px; height: 150px; background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                    <div style="text-align: center;">
                                        <div style="font-size: 3rem;">📱</div>
                                        <div style="color: #666; font-size: 0.8rem;">QR Code</div>
                                    </div>
                                </div>
                            </div>
                            <div style="margin-top: 15px;">
                                <div style="color: rgba(255,255,255,0.8);">UPI ID:</div>
                                <div style="font-family: monospace; font-size: 1.2rem; color: var(--gold); padding: 10px; background: rgba(0,0,0,0.3); border-radius: 5px; margin-top: 5px;">
                                    trimbakeshwar@upi
                                </div>
                            </div>
                        </div>
                    `;
                    break;
                    
                case 'card':
                    detailsHTML = `
                        <h4 style="color: var(--gold); margin-bottom: 15px;">Card Details</h4>
                        <div style="display: grid; gap: 15px;">
                            <input type="text" class="form-control" placeholder="Card Number" maxlength="16">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                <input type="text" class="form-control" placeholder="MM/YY">
                                <input type="text" class="form-control" placeholder="CVV" maxlength="3">
                            </div>
                            <input type="text" class="form-control" placeholder="Cardholder Name">
                        </div>
                    `;
                    break;
                    
                case 'netbanking':
                    detailsHTML = `
                        <h4 style="color: var(--gold); margin-bottom: 15px;">Net Banking</h4>
                        <select class="form-control">
                            <option value="">Select Bank</option>
                            <option value="sbi">State Bank of India</option>
                            <option value="hdfc">HDFC Bank</option>
                            <option value="icici">ICICI Bank</option>
                            <option value="axis">Axis Bank</option>
                            <option value="kotak">Kotak Mahindra Bank</option>
                            <option value="pnb">Punjab National Bank</option>
                            <option value="bob">Bank of Baroda</option>
                        </select>
                    `;
                    break;
                    
                case 'wallet':
                    detailsHTML = `
                        <h4 style="color: var(--gold); margin-bottom: 15px;">Digital Wallet</h4>
                        <div style="display: grid; gap: 10px;">
                            <label style="color: rgba(255,255,255,0.8);">
                                <input type="radio" name="wallet" value="paytm"> Paytm
                            </label>
                            <label style="color: rgba(255,255,255,0.8);">
                                <input type="radio" name="wallet" value="phonepe"> PhonePe
                            </label>
                            <label style="color: rgba(255,255,255,0.8);">
                                <input type="radio" name="wallet" value="gpay"> Google Pay
                            </label>
                            <label style="color: rgba(255,255,255,0.8);">
                                <input type="radio" name="wallet" value="amazonpay"> Amazon Pay
                            </label>
                        </div>
                    `;
                    break;
            }
            
            paymentDetails.innerHTML = detailsHTML;
            paymentDetails.style.display = 'block';
        }
        
        function updateAmount(newAmount) {
            document.getElementById('donationAmount').value = newAmount;
            document.getElementById('customAmount').value = newAmount;
            document.getElementById('displayAmount').textContent = newAmount.toLocaleString();
            
            // Update button styles
            document.querySelectorAll('.amount-btn').forEach(btn => {
                btn.classList.remove('active');
                if(parseInt(btn.dataset.amount) == newAmount) {
                    btn.classList.add('active');
                }
            });
        }
        
        // Form validation
        document.getElementById('donationForm').addEventListener('submit', function(event) {
            if (!selectedPaymentMethod) {
                event.preventDefault();
                alert('Please select a payment method');
                return;
            }
            
            const amount = parseFloat(document.getElementById('donationAmount').value);
            if (amount < 101) {
                event.preventDefault();
                alert('Minimum donation amount is ₹101');
                return;
            }
            
            // Show loading
            document.getElementById('submitBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            document.getElementById('submitBtn').disabled = true;
        });
        
        // Initialize amount buttons
        document.getElementById('customAmount').addEventListener('input', function() {
            updateAmount(parseFloat(this.value) || 0);
        });
    </script>
</body>
</html>