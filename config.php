<?php
$conn = new mysqli("localhost", "root", "", "trimbakeshwar");

if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

define('GOOGLE_CLIENT_ID', 'YOUR_GOOGLE_CLIENT_ID_HERE');
define('GOOGLE_CLIENT_SECRET', 'YOUR_GOOGLE_CLIENT_SECRET_HERE');
define('GOOGLE_REDIRECT_URI', 'http://localhost/TRAM/google_callback.php');

/* ---------- PAYMENT GATEWAY CONFIGURATION ---------- */

// Razorpay Configuration (Add your own keys)
define('RAZORPAY_KEY_ID', 'rzp_test_YOUR_KEY_ID_HERE'); // Replace with your Razorpay Key ID
define('RAZORPAY_KEY_SECRET', 'YOUR_KEY_SECRET_HERE'); // Replace with your Razorpay Key Secret

// Payment callback URLs
define('PAYMENT_SUCCESS_URL', 'http://localhost/TRAM/payment-success.php');
define('PAYMENT_FAILURE_URL', 'http://localhost/TRAM/payment-failed.php');

// Currency
define('CURRENCY', 'INR');

// Minimum and maximum donation amounts (in rupees)
define('MIN_DONATION_AMOUNT', 1);
define('MAX_DONATION_AMOUNT', 100000);

/* ---------- DONATION SYSTEM FUNCTIONS ---------- */

// Get donation categories
function getDonationCategories($conn) {
    // First check if table exists
    $check_table = $conn->query("SHOW TABLES LIKE 'donations'");
    
    if ($check_table->num_rows > 0) {
        // Table exists, try to get from donation_categories table
        $result = $conn->query("SHOW TABLES LIKE 'donation_categories'");
        if ($result->num_rows > 0) {
            $categories_result = $conn->query("SELECT * FROM donation_categories");
            if ($categories_result && $categories_result->num_rows > 0) {
                $categories = [];
                while($row = $categories_result->fetch_assoc()) {
                    $categories[] = $row;
                }
                return $categories;
            }
        }
    }
    
    // Fallback to hardcoded categories
    return [
        ['name' => 'Temple Maintenance', 'icon' => '🛕', 'description' => 'For temple repairs and maintenance'],
        ['name' => 'Annadanam (Food)', 'icon' => '🍚', 'description' => 'Free food distribution to pilgrims'],
        ['name' => 'Veda Pathashala', 'icon' => '📚', 'description' => 'Support Vedic education'],
        ['name' => 'Medical Camp', 'icon' => '🏥', 'description' => 'Medical facilities for pilgrims'],
        ['name' => 'Cow Shelter', 'icon' => '🐄', 'description' => 'Gau shala maintenance'],
        ['name' => 'Poor Devotee Help', 'icon' => '🙏', 'description' => 'Financial aid to needy devotees']
    ];
}

// Create donations table if not exists
function createDonationTable($conn) {
    $sql = "CREATE TABLE IF NOT EXISTS `donations` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `donor_name` VARCHAR(100) NOT NULL,
        `phone` VARCHAR(15),
        `email` VARCHAR(100),
        `amount` DECIMAL(10,2) NOT NULL,
        `category` VARCHAR(50) NOT NULL,
        `payment_method` VARCHAR(20) DEFAULT 'QR',
        `transaction_id` VARCHAR(100),
        `status` ENUM('Pending', 'Completed', 'Failed') DEFAULT 'Pending',
        `purpose` TEXT,
        `anonymous` TINYINT(1) DEFAULT 0,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) !== TRUE) {
        error_log("Failed to create donations table: " . $conn->error);
        return false;
    }
    return true;
}

// Create donation categories table if not exists
function createDonationCategoriesTable($conn) {
    $sql = "CREATE TABLE IF NOT EXISTS `donation_categories` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `icon` VARCHAR(20),
        `description` TEXT
    )";
    
    if ($conn->query($sql) !== TRUE) {
        error_log("Failed to create donation_categories table: " . $conn->error);
        return false;
    }
    
    // Check if categories exist
    $result = $conn->query("SELECT COUNT(*) as count FROM donation_categories");
    $row = $result->fetch_assoc();
    
    if ($row['count'] == 0) {
        // Insert default categories
        $categories = [
            "('Temple Maintenance', '🛕', 'For temple repairs and maintenance')",
            "('Annadanam (Food)', '🍚', 'Free food distribution to pilgrims')",
            "('Veda Pathashala', '📚', 'Support Vedic education')",
            "('Medical Camp', '🏥', 'Medical facilities for pilgrims')",
            "('Cow Shelter', '🐄', 'Gau shala maintenance')",
            "('Poor Devotee Help', '🙏', 'Financial aid to needy devotees')"
        ];
        
        $insert_sql = "INSERT INTO donation_categories (name, icon, description) VALUES " . implode(', ', $categories);
        if ($conn->query($insert_sql) !== TRUE) {
            error_log("Failed to insert donation categories: " . $conn->error);
        }
    }
    
    return true;
}

/* ---------- PAYMENT GATEWAY FUNCTIONS ---------- */

// Initialize Razorpay payment
function initiateRazorpayPayment($conn, $payment_data) {
    // Validate amount
    $amount = floatval($payment_data['amount']);
    if ($amount < MIN_DONATION_AMOUNT || $amount > MAX_DONATION_AMOUNT) {
        return ['success' => false, 'error' => 'Amount must be between ₹' . MIN_DONATION_AMOUNT . ' and ₹' . MAX_DONATION_AMOUNT];
    }
    
    // Generate order ID
    $order_id = 'ORDER_' . time() . '_' . rand(1000, 9999);
    
    // Save payment to database as pending
    $transaction_id = 'TXN_' . time() . rand(1000, 9999);
    
    $sql = "INSERT INTO donations (donor_name, phone, email, amount, category, 
            payment_method, transaction_id, status, purpose, anonymous) 
            VALUES (?, ?, ?, ?, ?, 'Razorpay', ?, 'Pending', ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssdsssi",
        $payment_data['name'],
        $payment_data['phone'],
        $payment_data['email'],
        $amount,
        $payment_data['category'],
        $transaction_id,
        $payment_data['purpose'] ?? '',
        $payment_data['anonymous'] ?? 0
    );
    
    if ($stmt->execute()) {
        $donation_id = $conn->insert_id;
        
        // Return payment data for frontend
        return [
            'success' => true,
            'order_id' => $order_id,
            'donation_id' => $donation_id,
            'transaction_id' => $transaction_id,
            'amount' => $amount * 100, // Convert to paise
            'currency' => CURRENCY,
            'key_id' => RAZORPAY_KEY_ID,
            'name' => 'Shri Trimbakeshwar Temple',
            'description' => 'Donation for ' . $payment_data['category'],
            'prefill' => [
                'name' => $payment_data['name'],
                'email' => $payment_data['email'],
                'contact' => $payment_data['phone']
            ],
            'notes' => [
                'category' => $payment_data['category'],
                'purpose' => $payment_data['purpose'] ?? ''
            ],
            'callback_url' => PAYMENT_SUCCESS_URL,
            'redirect' => true
        ];
    } else {
        return ['success' => false, 'error' => 'Failed to save payment details'];
    }
}

// Verify Razorpay payment
function verifyRazorpayPayment($razorpay_order_id, $razorpay_payment_id, $razorpay_signature) {
    $generated_signature = hash_hmac('sha256', $razorpay_order_id . '|' . $razorpay_payment_id, RAZORPAY_KEY_SECRET);
    
    if ($generated_signature == $razorpay_signature) {
        return ['success' => true, 'payment_id' => $razorpay_payment_id];
    } else {
        return ['success' => false, 'error' => 'Payment verification failed'];
    }
}

// Update payment status in database
function updatePaymentStatus($conn, $transaction_id, $status, $payment_id = null) {
    $sql = "UPDATE donations SET status = ?, transaction_id = ? WHERE transaction_id = ?";
    $stmt = $conn->prepare($sql);
    
    if ($payment_id) {
        $new_transaction_id = $transaction_id . '_' . $payment_id;
    } else {
        $new_transaction_id = $transaction_id;
    }
    
    $stmt->bind_param("sss", $status, $new_transaction_id, $transaction_id);
    return $stmt->execute();
}

// Generate payment receipt
function generatePaymentReceipt($conn, $donation_id) {
    $sql = "SELECT * FROM donations WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $donation_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $receipt = [
            'receipt_id' => 'RECEIPT_' . str_pad($row['id'], 6, '0', STR_PAD_LEFT),
            'date' => date('d/m/Y', strtotime($row['created_at'])),
            'time' => date('h:i A', strtotime($row['created_at'])),
            'donor_name' => $row['anonymous'] ? 'Anonymous' : $row['donor_name'],
            'amount' => '₹' . number_format($row['amount'], 2),
            'category' => $row['category'],
            'transaction_id' => $row['transaction_id'],
            'payment_method' => $row['payment_method'],
            'status' => $row['status']
        ];
        
        return $receipt;
    }
    
    return null;
}

// Save donation to database
function saveDonation($conn, $donation_data) {
    // Ensure tables exist
    createDonationTable($conn);
    
    $sql = "INSERT INTO donations (donor_name, phone, email, amount, category, 
            payment_method, transaction_id, status, purpose, anonymous) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        return false;
    }
    
    $stmt->bind_param(
        "sssdsssssi",
        $donation_data['name'],
        $donation_data['phone'],
        $donation_data['email'],
        $donation_data['amount'],
        $donation_data['category'],
        $donation_data['payment_method'],
        $donation_data['transaction_id'],
        $donation_data['status'],
        $donation_data['purpose'],
        $donation_data['anonymous']
    );
    
    $result = $stmt->execute();
    if (!$result) {
        error_log("Donation save failed: " . $stmt->error);
    }
    
    $stmt->close();
    return $result;
}

// Generate transaction ID
function generateTransactionId() {
    return 'DON' . time() . rand(1000, 9999);
}

// Get donation stats
function getDonationStats($conn) {
    $stats = [
        'total_donations' => 0,
        'total_amount' => 0,
        'today_donations' => 0,
        'today_amount' => 0
    ];
    
    // Check if donations table exists
    $result = $conn->query("SHOW TABLES LIKE 'donations'");
    if ($result->num_rows == 0) {
        return $stats;
    }
    
    // Total donations
    $result = $conn->query("SELECT COUNT(*) as count, SUM(amount) as total FROM donations WHERE status = 'Completed'");
    if ($result && $row = $result->fetch_assoc()) {
        $stats['total_donations'] = $row['count'] ?: 0;
        $stats['total_amount'] = $row['total'] ?: 0;
    }
    
    // Today's donations
    $result = $conn->query("SELECT COUNT(*) as count, SUM(amount) as total FROM donations 
                           WHERE DATE(created_at) = CURDATE() AND status = 'Completed'");
    if ($result && $row = $result->fetch_assoc()) {
        $stats['today_donations'] = $row['count'] ?: 0;
        $stats['today_amount'] = $row['total'] ?: 0;
    }
    
    return $stats;
}

// Generate QR data for UPI payment
function generateQRData($amount, $category, $transaction_id) {
    $data = [
        'upi_id' => 'trimbakeshwar.temple@okhdfcbank',
        'name' => 'Shri Trimbakeshwar Temple Trust',
        'amount' => $amount,
        'currency' => 'INR',
        'category' => $category,
        'transaction_id' => $transaction_id,
        'note' => 'Donation for ' . $category
    ];
    
    return json_encode($data);
}

// Initialize donation system tables (call this once)
function initializeDonationSystem($conn) {
    createDonationTable($conn);
    createDonationCategoriesTable($conn);
}

// Call initialization (will create tables if they don't exist)
initializeDonationSystem($conn);
?>

<!-- Razorpay Checkout Integration Script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
// Razorpay payment handler
function processRazorpayPayment(paymentData) {
    var options = {
        key: paymentData.key_id,
        amount: paymentData.amount,
        currency: paymentData.currency,
        name: paymentData.name,
        description: paymentData.description,
        order_id: paymentData.order_id,
        handler: function(response) {
            // Handle successful payment
            window.location.href = paymentData.callback_url + 
                '?payment_id=' + response.razorpay_payment_id + 
                '&order_id=' + response.razorpay_order_id + 
                '&signature=' + response.razorpay_signature +
                '&donation_id=' + paymentData.donation_id;
        },
        prefill: {
            name: paymentData.prefill.name,
            email: paymentData.prefill.email,
            contact: paymentData.prefill.contact
        },
        notes: paymentData.notes,
        theme: {
            color: '#4f46e5'
        },
        modal: {
            ondismiss: function() {
                // Handle payment cancellation
                window.location.href = '<?php echo PAYMENT_FAILURE_URL; ?>?reason=user_cancelled';
            }
        }
    };
    
    var rzp = new Razorpay(options);
    rzp.open();
}

// Function to initiate payment from form
function initiatePayment(formData) {
    // Show loading state
    document.getElementById('payButton').innerHTML = 'Processing...';
    document.getElementById('payButton').disabled = true;
    
    // Send data to server
    fetch('process-payment.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Process payment with Razorpay
            processRazorpayPayment(data);
        } else {
            alert('Payment failed: ' + data.error);
            document.getElementById('payButton').innerHTML = 'Pay Now';
            document.getElementById('payButton').disabled = false;
        }
    })
    .catch(error => {
        alert('Error: ' + error);
        document.getElementById('payButton').innerHTML = 'Pay Now';
        document.getElementById('payButton').disabled = false;
    });
}
</script>