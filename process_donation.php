<?php
// process_donation.php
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get all form fields
    $fullName = isset($_POST['fullName']) ? trim($_POST['fullName']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $pan = isset($_POST['pan']) ? trim($_POST['pan']) : '';
    $prayer = isset($_POST['prayer']) ? trim($_POST['prayer']) : '';
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';
    $amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
    $paymentMethod = isset($_POST['payment_method']) ? trim($_POST['payment_method']) : '';
    $devotee_id = isset($_POST['devotee_id']) ? intval($_POST['devotee_id']) : 0;
    
    // Additional payment verification fields
    $transactionId = isset($_POST['transaction_id']) ? trim($_POST['transaction_id']) : '';
    $bankReference = isset($_POST['bank_reference']) ? trim($_POST['bank_reference']) : '';
    $utrNumber = isset($_POST['utr_number']) ? trim($_POST['utr_number']) : '';
    
    // Validate required fields
    $errors = [];
    
    if (empty($fullName)) {
        $errors[] = 'Full Name is required';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid Email Address is required';
    }
    
    if (empty($phone)) {
        $errors[] = 'Phone Number is required';
    }
    
    if ($amount < 101) {
        $errors[] = 'Minimum donation amount is ₹101';
    }
    
    if (empty($category)) {
        $errors[] = 'Donation Category is required';
    }
    
    if (empty($paymentMethod)) {
        $errors[] = 'Payment Method is required';
    }
    
    // If there are errors, redirect back with errors
    if (!empty($errors)) {
        $_SESSION['donation_errors'] = $errors;
        header('Location: donation_form.php?category=' . urlencode($category) . '&amount=' . $amount);
        exit();
    }
    
    // Generate unique donation ID
    $donationId = 'DON' . date('YmdHis') . rand(100, 999);
    
    try {
        // Check minimum amount for category
        $stmt = $db->prepare("SELECT min_amount FROM donation_categories WHERE category_name = ?");
        $stmt->execute([$category]);
        $categoryData = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($categoryData && $amount < $categoryData['min_amount']) {
            $_SESSION['donation_errors'] = ["Minimum amount for this category is ₹" . $categoryData['min_amount']];
            header('Location: donation_form.php?category=' . urlencode($category) . '&amount=' . $amount);
            exit();
        }
        
        // Insert donation into database with PENDING status
        $stmt = $db->prepare("
            INSERT INTO donations 
            (donation_id, devotee_id, donor_name, donor_email, donor_phone, donor_address, 
             pan_number, category, amount, payment_method, transaction_id, bank_reference,
             utr_number, prayer_message, payment_status, verification_status, payment_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'pending', NOW())
        ");
        
        $stmt->execute([
            $donationId,
            $devotee_id ?: null,
            $fullName,
            $email,
            $phone,
            $address,
            $pan,
            $category,
            $amount,
            $paymentMethod,
            $transactionId,
            $bankReference,
            $utrNumber,
            $prayer
        ]);
        
        // Send email notification
        sendDonationConfirmation($email, $fullName, $donationId, $amount, $category);
        
        // Redirect to success page
        header('Location: donation_pending.php?id=' . $donationId);
        exit();
        
    } catch (PDOException $e) {
        $_SESSION['donation_errors'] = ["Database error: " . $e->getMessage()];
        header('Location: donation_form.php?category=' . urlencode($category) . '&amount=' . $amount);
        exit();
    }
} else {
    // If not POST request, redirect to donation form
    header('Location: donation_form.php');
    exit();
}

function sendDonationConfirmation($email, $name, $donationId, $amount, $category) {
    $subject = "Donation Received - Pending Verification - Trimbakeshwar Temple";
    $message = "
    Dear $name,
    
    Thank you for your donation of ₹$amount for $category.
    
    Donation Details:
    - Donation ID: $donationId
    - Amount: ₹$amount
    - Category: $category
    - Date: " . date('d/m/Y') . "
    - Status: Pending Verification
    
    IMPORTANT: Your donation is currently pending verification.
    Our team will verify the payment within 24-48 hours.
    
    Please keep your transaction reference/UTR number ready for verification.
    
    You will receive another email once your donation is verified.
    
    Om Namah Shivaya!
    Trimbakeshwar Temple Trust
    ";
    
    // Uncomment to send actual email
    // mail($email, $subject, $message);
    
    return true;
}
?>