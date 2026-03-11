<?php
$conn = new mysqli("localhost", "root", "", "trimbakeshwar");

if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

/* ---------- AUTH & DB CONFIGURATION ---------- */
function initializeUserAuthTables($conn) {
    // Create users table for Email/Password auth
    $sql = "CREATE TABLE IF NOT EXISTS `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `email` VARCHAR(100) UNIQUE NOT NULL,
        `phone` VARCHAR(20),
        `password_hash` VARCHAR(255) NOT NULL,
        `role` ENUM('user', 'admin') DEFAULT 'user',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($sql);

    // Create temple_entry_logs table for QR tracking
    $sql_logs = "CREATE TABLE IF NOT EXISTS `temple_entry_logs` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `user_email` VARCHAR(100) NOT NULL,
        `status` ENUM('entered', 'exited') NOT NULL,
        `timestamp` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->query($sql_logs);
}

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
        `status` VARCHAR(50) DEFAULT 'waiting for confirmation',
        `payment_screenshot` VARCHAR(255) DEFAULT NULL,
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

// QR manual payment functions replacing Razorpay
// Save payment to database as waiting for confirmation
function initiateManualPayment($conn, $payment_data) {
    // Validate amount
    $amount = floatval($payment_data['amount']);
    
    // Save payment to database as waiting for confirmation
    $transaction_id = 'TXN_' . time() . rand(1000, 9999);
    
    $sql = "INSERT INTO donations (donor_name, phone, email, amount, category, 
            payment_method, transaction_id, status, purpose, anonymous, payment_screenshot) 
            VALUES (?, ?, ?, ?, ?, 'QR', ?, 'waiting for confirmation', ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssdsssis",
        $payment_data['name'],
        $payment_data['phone'],
        $payment_data['email'],
        $amount,
        $payment_data['category'],
        $transaction_id,
        $payment_data['purpose'],
        $payment_data['anonymous'],
        $payment_data['screenshot_path']
    );
    
    if ($stmt->execute()) {
        $donation_id = $conn->insert_id;
        
        return [
            'success' => true,
            'donation_id' => $donation_id,
            'transaction_id' => $transaction_id,
        ];
    } else {
        return ['success' => false, 'error' => 'Failed to save payment details'];
    }
}

// Update payment status in database by Admin
function updatePaymentStatus($conn, $transaction_id, $status) {
    $sql = "UPDATE donations SET status = ? WHERE transaction_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $status, $transaction_id);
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
            payment_method, transaction_id, status, purpose, anonymous, payment_screenshot) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        return false;
    }
    
    $stmt->bind_param(
        "sssdsssssis",
        $donation_data['name'],
        $donation_data['phone'],
        $donation_data['email'],
        $donation_data['amount'],
        $donation_data['category'],
        $donation_data['payment_method'],
        $donation_data['transaction_id'],
        $donation_data['status'],
        $donation_data['purpose'],
        $donation_data['anonymous'],
        $donation_data['payment_screenshot']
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
    $result = $conn->query("SELECT COUNT(*) as count, SUM(amount) as total FROM donations WHERE status = 'approved'");
    if ($result && $row = $result->fetch_assoc()) {
        $stats['total_donations'] = $row['count'] ?: 0;
        $stats['total_amount'] = $row['total'] ?: 0;
    }
    
    // Today's donations
    $result = $conn->query("SELECT COUNT(*) as count, SUM(amount) as total FROM donations 
                           WHERE DATE(created_at) = CURDATE() AND status = 'approved'");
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
function initializeAllTables($conn) {
    initializeUserAuthTables($conn);
    createDonationTable($conn);
    createDonationCategoriesTable($conn);
    
    // Darshan Tables
    $conn->query("CREATE TABLE IF NOT EXISTS darshan_slots (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        start_time TIME,
        end_time TIME,
        capacity INT DEFAULT 100
    )");
    
    $conn->query("CREATE TABLE IF NOT EXISTS darshan_tokens (
        id INT AUTO_INCREMENT PRIMARY KEY,
        slot_id INT,
        name VARCHAR(100),
        phone VARCHAR(20),
        token_no INT,
        status VARCHAR(50) DEFAULT 'waiting for confirmation',
        payment_screenshot VARCHAR(255) DEFAULT NULL,
        issued_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Check donations table for missing columns carefully
    $res = $conn->query("SHOW COLUMNS FROM donations LIKE 'payment_screenshot'");
    if($res && $res->num_rows == 0) {
        $conn->query("ALTER TABLE donations ADD COLUMN payment_screenshot VARCHAR(255) DEFAULT NULL");
    }
    $res = $conn->query("SHOW COLUMNS FROM darshan_tokens LIKE 'payment_screenshot'");
    if($res && $res->num_rows == 0) {
        $conn->query("ALTER TABLE darshan_tokens ADD COLUMN payment_screenshot VARCHAR(255) DEFAULT NULL");
    }
    
    // Rooms Tables
    $conn->query("CREATE TABLE IF NOT EXISTS rooms (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        type VARCHAR(50),
        capacity INT,
        price DECIMAL(10,2) NOT NULL,
        description TEXT,
        amenities TEXT,
        image_url VARCHAR(255)
    )");

    $conn->query("CREATE TABLE IF NOT EXISTS room_bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        booking_id VARCHAR(50) NOT NULL,
        room_id INT,
        full_name VARCHAR(100),
        phone VARCHAR(20),
        email VARCHAR(100),
        checkin DATE,
        checkout DATE,
        guests INT,
        amount DECIMAL(10,2),
        payment_id VARCHAR(100),
        payment_status VARCHAR(50) DEFAULT 'waiting for confirmation',
        payment_screenshot VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Seva Tables
    $conn->query("CREATE TABLE IF NOT EXISTS seva_types (
        id INT AUTO_INCREMENT PRIMARY KEY,
        category_id INT DEFAULT 0,
        seva_name VARCHAR(100) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        is_available TINYINT(1) DEFAULT 1
    )");
    
    $conn->query("CREATE TABLE IF NOT EXISTS seva_bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        booking_id VARCHAR(50) NOT NULL,
        full_name VARCHAR(100),
        phone VARCHAR(20),
        email VARCHAR(100),
        seva_id INT,
        booking_date DATE,
        people INT,
        total_amount DECIMAL(10,2),
        payment_id VARCHAR(100),
        payment_status VARCHAR(50) DEFAULT 'waiting for confirmation',
        payment_screenshot VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
}

// Call initialization (will create tables if they don't exist)
initializeAllTables($conn);
?>