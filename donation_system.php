<?php
/*************************************************
 * Trimbakeshwar Temple - Donation System
 * Handles donations with QR payment
 *************************************************/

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

// Handle form submission
$success = '';
$error = '';
$transaction_id = 'DON' . time() . rand(100, 999);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);
    $category = trim($_POST['category'] ?? '');
    $purpose = trim($_POST['purpose'] ?? '');
    $anonymous = isset($_POST['anonymous']) ? 1 : 0;
    $payment_method = 'QR';
    
    if (empty($name) || $amount <= 0 || empty($category)) {
        $error = "Please fill all required fields and enter a valid amount.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($email)) {
        $error = "Please enter a valid email address.";
    } else {
        // Generate unique transaction ID
        $transaction_id = 'DON' . time() . rand(1000, 9999);
        
        // Save to database
        $donation_data = [
            'name' => $anonymous ? 'Anonymous Donor' : $name,
            'phone' => $phone,
            'email' => $email,
            'amount' => $amount,
            'category' => $category,
            'payment_method' => $payment_method,
            'transaction_id' => $transaction_id,
            'status' => 'Pending',
            'purpose' => $purpose,
            'anonymous' => $anonymous
        ];
        
        // Function to save donation (you'll need to create this)
        if (saveDonation($db, $donation_data)) {
            $success = "Donation submitted successfully! Please complete the payment.";
        } else {
            $error = "Failed to save donation. Please try again.";
        }
    }
}

// Get donation categories
$categories = getDonationCategories($db);

// Quick donation amounts
$quick_amounts = [101, 501, 1100, 2100, 5100, 11000, 21000, 51000];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make a Donation - Trimbakeshwar Temple</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700;800&family=Tangerine:wght@700&display=swap" rel="stylesheet">
    
    <!-- QR Code Library -->
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
    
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
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 30px;
        }
        
        /* Donation Form */
        .donation-form {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(218, 165, 32, 0.2);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .page-title {
            font-family: 'Playfair Display', serif;
            color: var(--gold);
            font-size: 2.5rem;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            color: var(--gold);
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 1.1rem;
        }
        
        .form-control {
            width: 100%;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(218, 165, 32, 0.3);
            border-radius: 10px;
            color: white;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 0 2px rgba(218, 165, 32, 0.2);
            background: rgba(255, 255, 255, 0.15);
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }
        
        .checkbox-group input {
            width: 20px;
            height: 20px;
        }
        
        /* Quick Amounts */
        .quick-amounts {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin: 25px 0;
        }
        
        .amount-btn {
            background: rgba(218, 165, 32, 0.1);
            border: 2px solid rgba(218, 165, 32, 0.3);
            color: var(--light);
            padding: 15px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .amount-btn:hover {
            background: rgba(218, 165, 32, 0.3);
            border-color: var(--gold);
            transform: translateY(-3px);
        }
        
        .amount-btn.active {
            background: linear-gradient(135deg, var(--saffron), var(--gold));
            border-color: var(--gold);
            color: var(--dark);
        }
        
        /* Categories */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin: 25px 0;
        }
        
        .category-btn {
            background: rgba(139, 0, 0, 0.2);
            border: 2px solid rgba(218, 165, 32, 0.3);
            color: var(--light);
            padding: 20px 15px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .category-btn:hover {
            background: rgba(139, 0, 0, 0.4);
            border-color: var(--gold);
            transform: translateY(-3px);
        }
        
        .category-btn.active {
            background: rgba(139, 0, 0, 0.6);
            border-color: var(--saffron);
        }
        
        .category-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        /* Submit Button */
        .submit-btn {
            background: linear-gradient(135deg, var(--saffron), var(--gold));
            color: var(--dark);
            border: none;
            padding: 18px 40px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        
        .submit-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(218, 165, 32, 0.4);
        }
        
        /* Payment Section */
        .payment-section {
            background: rgba(26, 10, 0, 0.8);
            border-radius: 20px;
            padding: 30px;
            border: 2px solid var(--gold);
            position: sticky;
            top: 30px;
        }
        
        .payment-title {
            color: var(--gold);
            font-size: 1.8rem;
            margin-bottom: 25px;
            text-align: center;
        }
        
        .qr-container {
            background: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 25px;
        }
        
        #qrCode {
            width: 250px;
            height: 250px;
            margin: 0 auto;
        }
        
        .payment-details {
            background: rgba(0, 0, 0, 0.3);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .detail-row:last-child {
            border-bottom: none;
        }
        
        /* Messages */
        .success-message {
            background: rgba(40, 167, 69, 0.2);
            color: #d4edda;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid var(--success);
            margin-bottom: 25px;
        }
        
        .error-message {
            background: rgba(220, 53, 69, 0.2);
            color: #f8d7da;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid var(--danger);
            margin-bottom: 25px;
        }
        
        /* Payment Instructions */
        .instructions {
            background: rgba(218, 165, 32, 0.1);
            padding: 20px;
            border-radius: 15px;
            margin-top: 25px;
        }
        
        .instructions h4 {
            color: var(--gold);
            margin-bottom: 15px;
        }
        
        .instructions ul {
            list-style: none;
            padding-left: 0;
        }
        
        .instructions li {
            padding: 8px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .instructions i {
            color: var(--gold);
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .container {
                grid-template-columns: 1fr;
            }
            
            .payment-section {
                position: static;
            }
            
            .quick-amounts {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .category-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .donation-form {
                padding: 25px;
            }
            
            .page-title {
                font-size: 2rem;
            }
            
            .amount-btn {
                padding: 12px;
                font-size: 1rem;
            }
        }
        
        /* Back Button */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--gold);
            text-decoration: none;
            margin-bottom: 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .back-btn:hover {
            color: var(--saffron);
            transform: translateX(-5px);
        }
    </style>
</head>
<body>
    <a href="index.php" class="back-btn">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
    
    <div class="container">
        <!-- Donation Form -->
        <div class="donation-form">
            <h1 class="page-title">
                <i class="fas fa-donate"></i> Make a Donation
            </h1>
            
            <?php if($success): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form id="donationForm" method="POST">
                <input type="hidden" name="transaction_id" value="<?php echo $transaction_id; ?>">
                
                <div class="form-group">
                    <label for="name">Your Name *</label>
                    <input type="text" id="name" name="name" class="form-control" 
                           placeholder="Enter your full name" required
                           value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" class="form-control" 
                           placeholder="Enter 10-digit mobile number" required
                           pattern="[0-9]{10}"
                           value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" 
                           placeholder="Enter email for receipt"
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label>Donation Amount (₹) *</label>
                    <input type="number" id="amount" name="amount" class="form-control" 
                           placeholder="Enter amount in rupees" min="1" required
                           value="<?php echo htmlspecialchars($_POST['amount'] ?? ''); ?>">
                    
                    <p style="margin-top: 15px; color: var(--gold); font-weight: 500;">
                        Quick Select Amount:
                    </p>
                    <div class="quick-amounts">
                        <?php foreach($quick_amounts as $amount): ?>
                            <button type="button" class="amount-btn" 
                                    onclick="setAmount(<?php echo $amount; ?>)">
                                ₹ <?php echo number_format($amount); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Select Donation Category *</label>
                    <div class="category-grid">
                        <?php foreach($categories as $category): ?>
                            <button type="button" class="category-btn" 
                                    onclick="setCategory('<?php echo htmlspecialchars($category['name']); ?>')">
                                <div class="category-icon"><?php echo $category['icon']; ?></div>
                                <div style="font-weight: 500;"><?php echo htmlspecialchars($category['name']); ?></div>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" id="category" name="category" required>
                </div>
                
                <div class="form-group">
                    <label for="purpose">Purpose of Donation</label>
                    <textarea id="purpose" name="purpose" class="form-control" rows="3" 
                              placeholder="Optional: Specify purpose of donation"><?php echo htmlspecialchars($_POST['purpose'] ?? ''); ?></textarea>
                </div>
                
                <div class="checkbox-group">
                    <input type="checkbox" id="anonymous" name="anonymous" value="1"
                           <?php echo isset($_POST['anonymous']) ? 'checked' : ''; ?>>
                    <label for="anonymous" style="color: rgba(255,255,255,0.8); margin-bottom: 0;">
                        Make this donation anonymous
                    </label>
                </div>
                
                <button type="submit" class="submit-btn">
                    <i class="fas fa-heart"></i> Proceed to Payment
                </button>
            </form>
        </div>
        
        <!-- Payment Section -->
        <div class="payment-section">
            <h2 class="payment-title">
                <i class="fas fa-qrcode"></i> Payment via QR
            </h2>
            
            <div class="qr-container">
                <div id="qrCode"></div>
                <p style="margin-top: 15px; color: #333; font-weight: 500;">
                    Scan QR to Pay
                </p>
            </div>
            
            <div class="payment-details">
                <div class="detail-row">
                    <span>Transaction ID:</span>
                    <span style="color: var(--gold); font-weight: 500;"><?php echo $transaction_id; ?></span>
                </div>
                <div class="detail-row">
                    <span>Payment Method:</span>
                    <span style="color: var(--gold); font-weight: 500;">UPI QR Code</span>
                </div>
                <div class="detail-row">
                    <span>UPI ID:</span>
                    <span style="color: var(--gold); font-weight: 500;">trimbakeshwar.temple@okhdfcbank</span>
                </div>
                <div class="detail-row">
                    <span>Account Name:</span>
                    <span style="color: var(--gold); font-weight: 500;">Shri Trimbakeshwar Temple Trust</span>
                </div>
            </div>
            
            <div class="instructions">
                <h4><i class="fas fa-info-circle"></i> Payment Instructions:</h4>
                <ul>
                    <li>
                        <i class="fas fa-mobile-alt"></i>
                        <span>Open any UPI app (GPay, PhonePe, Paytm)</span>
                    </li>
                    <li>
                        <i class="fas fa-qrcode"></i>
                        <span>Scan the QR code above</span>
                    </li>
                    <li>
                        <i class="fas fa-rupee-sign"></i>
                        <span>Enter donation amount as shown</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Complete the payment</span>
                    </li>
                    <li>
                        <i class="fas fa-save"></i>
                        <span>Save transaction receipt</span>
                    </li>
                </ul>
            </div>
            
            <div style="text-align: center; margin-top: 25px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
                <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem;">
                    <i class="fas fa-shield-alt"></i> Your payment is secure and encrypted
                </p>
                <p style="color: rgba(255,255,255,0.6); font-size: 0.8rem; margin-top: 10px;">
                    All donations are eligible for 80G tax exemption
                </p>
            </div>
        </div>
    </div>
    
    <script>
        // Set amount from quick buttons
        function setAmount(amount) {
            document.getElementById('amount').value = amount;
            
            // Update active state
            document.querySelectorAll('.amount-btn').forEach(btn => {
                btn.classList.remove('active');
                if (btn.textContent.includes('₹ ' + amount.toLocaleString())) {
                    btn.classList.add('active');
                }
            });
            
            // Update QR code
            updateQRCode(amount);
        }
        
        // Set category
        function setCategory(category) {
            document.getElementById('category').value = category;
            
            // Update active state
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.classList.remove('active');
                if (btn.querySelector('div:nth-child(2)').textContent === category) {
                    btn.classList.add('active');
                }
            });
        }
        
        // Generate QR Code
        function generateQRCode(amount, purpose = '') {
            const qrContainer = document.getElementById('qrCode');
            qrContainer.innerHTML = '';
            
            const qrData = {
                upi_id: 'trimbakeshwar.temple@okhdfcbank',
                name: 'Shri Trimbakeshwar Temple Trust',
                amount: amount,
                currency: 'INR',
                purpose: purpose || 'Donation',
                note: 'Donation for temple activities'
            };
            
            const qrString = JSON.stringify(qrData);
            
            QRCode.toCanvas(qrContainer, qrString, {
                width: 250,
                height: 250,
                margin: 2,
                color: {
                    dark: '#000000',
                    light: '#FFFFFF'
                }
            }, function(error) {
                if (error) {
                    console.error('QR Code generation error:', error);
                    qrContainer.innerHTML = '<div style="color: red;">QR Code Error</div>';
                }
            });
        }
        
        // Update QR code when amount changes
        function updateQRCode(amount) {
            const purpose = document.getElementById('purpose').value || 
                           document.getElementById('category').value || 
                           'Donation';
            generateQRCode(amount, purpose);
        }
        
        // Form validation
        document.getElementById('donationForm').addEventListener('submit', function(e) {
            const amount = parseFloat(document.getElementById('amount').value);
            const category = document.getElementById('category').value;
            
            if (!amount || amount <= 0) {
                e.preventDefault();
                alert('Please enter a valid donation amount.');
                document.getElementById('amount').focus();
                return false;
            }
            
            if (!category) {
                e.preventDefault();
                alert('Please select a donation category.');
                return false;
            }
            
            // Show confirmation
            const confirmed = confirm(
                `Confirm Donation:\n\n` +
                `Amount: ₹ ${amount.toLocaleString()}\n` +
                `Category: ${category}\n\n` +
                `Proceed to payment?`
            );
            
            if (!confirmed) {
                e.preventDefault();
                return false;
            }
        });
        
        // Real-time amount validation
        document.getElementById('amount').addEventListener('input', function() {
            const amount = parseFloat(this.value);
            if (amount > 0) {
                updateQRCode(amount);
                
                // Update button active state
                document.querySelectorAll('.amount-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
            }
        });
        
        // Category selection from textarea
        document.getElementById('purpose').addEventListener('input', function() {
            const amount = parseFloat(document.getElementById('amount').value) || 0;
            if (amount > 0) {
                updateQRCode(amount);
            }
        });
        
        // Initialize QR code with default amount
        document.addEventListener('DOMContentLoaded', function() {
            const defaultAmount = parseFloat(document.getElementById('amount').value) || 101;
            const defaultCategory = document.getElementById('category').value || 'Temple Maintenance';
            
            // Set active category if exists
            if (defaultCategory) {
                setCategory(defaultCategory);
            }
            
            // Generate initial QR code
            generateQRCode(defaultAmount, defaultCategory);
            
            // Auto-fill test data for demo (remove in production)
            if (!document.getElementById('name').value) {
                document.getElementById('name').value = 'Devotee Name';
                document.getElementById('phone').value = '9876543210';
                document.getElementById('email').value = 'devotee@example.com';
                setAmount(101);
                setCategory('Temple Maintenance');
            }
        });
        
        // Print receipt function (for after payment)
        function printReceipt() {
            const name = document.getElementById('name').value;
            const amount = document.getElementById('amount').value;
            const category = document.getElementById('category').value;
            const transactionId = '<?php echo $transaction_id; ?>';
            const date = new Date().toLocaleDateString('en-IN');
            
            const receipt = `
                <div style="padding: 20px; background: white; color: black; max-width: 400px; margin: 0 auto;">
                    <h2 style="color: #8B4513; text-align: center;">Trimbakeshwar Temple</h2>
                    <hr>
                    <p><strong>Transaction ID:</strong> ${transactionId}</p>
                    <p><strong>Date:</strong> ${date}</p>
                    <p><strong>Donor:</strong> ${name}</p>
                    <p><strong>Amount:</strong> ₹ ${parseFloat(amount).toLocaleString()}</p>
                    <p><strong>Category:</strong> ${category}</p>
                    <p><strong>Payment Method:</strong> UPI QR</p>
                    <hr>
                    <p style="text-align: center; font-size: 0.9rem;">
                        Thank you for your generous donation!<br>
                        ॐ नमः शिवाय
                    </p>
                </div>
            `;
            
            const win = window.open('', '_blank');
            win.document.write(receipt);
            win.document.close();
            win.print();
        }
    </script>
</body>
</html>