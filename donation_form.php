<?php
session_start();
require_once __DIR__ . '/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Get user details
$user_stmt = $conn->prepare("SELECT name, phone, email FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();

// Get categories
$categories = getDonationCategories($conn);

// Get recent transactions
$recent_stmt = $conn->prepare("SELECT amount, category, status, created_at FROM donations WHERE email = ? ORDER BY created_at DESC LIMIT 5");
$recent_stmt->bind_param("s", $user['email']);
$recent_stmt->execute();
$recent_result = $recent_stmt->get_result();
$recent_donations = $recent_result->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_donation'])) {
    $amount = floatval($_POST['amount']);
    $category = $_POST['category'];
    $purpose = trim($_POST['purpose'] ?? '');
    
    if ($amount < 1) {
        $error = "Minimum donation is ₹1";
    } else {
        // Handle file upload
        $screenshot_path = null;
        if (isset($_FILES['screenshot']) && $_FILES['screenshot']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/payments/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            
            $file_ext = strtolower(pathinfo($_FILES['screenshot']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (in_array($file_ext, $allowed)) {
                $new_filename = 'donation_' . time() . '_' . $user_id . '.' . $file_ext;
                $target_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['screenshot']['tmp_name'], $target_path)) {
                    $screenshot_path = $target_path;
                } else {
                    $error = "Failed to upload screenshot.";
                }
            } else {
                $error = "Invalid file type. Only JPG, PNG, WEBP allowed.";
            }
        } else {
            $error = "Payment screenshot is required.";
        }
        
        if (empty($error)) {
            $payment_data = [
                'name' => $user['name'],
                'phone' => $user['phone'],
                'email' => $user['email'],
                'amount' => $amount,
                'category' => $category,
                'purpose' => $purpose,
                'anonymous' => isset($_POST['anonymous']) ? 1 : 0,
                'screenshot_path' => $screenshot_path
            ];
            
            // This function is defined in my updated config.php
            $result = initiateManualPayment($conn, $payment_data);
            
            if ($result['success']) {
                $success = "Donation received! Transaction ID: " . $result['transaction_id'] . ". Status: Waiting for confirmation.";
                
                // refresh
                $recent_stmt->execute();
                $recent_donations = $recent_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            } else {
                $error = $result['error'];
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Make a Donation - Trimbakeshwar</title>
<link rel="stylesheet" href="assets/css/modern-ui.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<nav class="glass-nav">
    <div class="container" style="display:flex; justify-content:space-between; align-items:center; padding: 15px 0;">
        <a href="index.php" style="color:#fff; text-decoration:none; font-size:1.5rem; font-weight:700;">
            <i class="fa-solid fa-om" style="color:var(--primary-orange);"></i> TRIMBAKESHWAR
        </a>
        <div style="display:flex; gap:20px;">
            <a href="index.php" class="nav-link">Home</a>
            <a href="user_dashboard.php" class="nav-link">My Dashboard</a>
            <a href="logout.php" class="btn btn-outline" style="padding: 8px 16px;">Logout</a>
        </div>
    </div>
</nav>

<div class="container" style="margin-top: 40px; margin-bottom: 60px;">
    
    <div class="glass-panel" style="padding: 30px; margin-bottom: 30px; text-align: center;">
        <h1 class="text-gradient" style="font-size: 2.5rem;"><i class="fa-solid fa-hand-holding-heart"></i> Temple Contributions</h1>
        <p style="color: var(--text-secondary);">Your generic contributions support the temple's daily operations, Vedic education, and food distribution.</p>
    </div>

    <?php if ($error): ?>
        <div style="background: rgba(255, 61, 0, 0.1); border-left: 4px solid var(--error); padding: 15px; border-radius: 8px; margin-bottom: 20px; color: var(--error);">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div style="background: rgba(0, 230, 118, 0.1); border-left: 4px solid var(--success); padding: 15px; border-radius: 8px; margin-bottom: 20px; color: var(--success);">
            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 350px; gap: 30px;">
        
        <!-- Booking Form Section -->
        <div class="glass-panel" style="padding: 30px;">
            <h3 style="margin-bottom: 20px; color: var(--primary-orange);">Donation Details</h3>
            
            <form method="POST" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <select name="category" class="form-control" required>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat['name']); ?>">
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Amount (₹) *</label>
                    <input type="number" name="amount" id="donationAmount" class="form-control" placeholder="Enter Amount" required min="1" onkeyup="updateTotal()">
                </div>

                <div class="form-group">
                    <label class="form-label">Purpose/Note (Optional)</label>
                    <input type="text" name="purpose" class="form-control" placeholder="For blessing of...">
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; color: var(--text-secondary); font-size: 0.95rem;">
                        <input type="checkbox" name="anonymous" value="1" style="width: 18px; height: 18px;"> Donate Anonymously
                    </label>
                </div>

                <div class="form-group" style="margin-top: 30px; border-top: 1px dashed var(--border-color); padding-top: 20px;">
                    <h4 style="margin-bottom: 15px;">Amount to Transfer: <span id="totalDisplay" style="color: var(--primary-orange); font-size: 1.5rem;">₹0</span></h4>
                    <p style="color: var(--text-secondary); margin-bottom: 15px; font-size: 0.9rem;">Please scan the QR on the right, make the payment, and upload the screenshot below.</p>
                    
                    <label class="form-label">Upload Payment Screenshot *</label>
                    <div class="file-upload-wrapper">
                        <input type="file" name="screenshot" accept="image/png, image/jpeg, image/webp" class="file-upload-input" onchange="previewFile(this)" required>
                        <div class="file-upload-view">
                            <i class="fa-solid fa-cloud-arrow-up file-upload-icon"></i>
                            <span style="font-weight: 500;" id="fileNameSpan">Drag and drop or click to browse</span>
                        </div>
                    </div>
                    
                    <button type="submit" name="submit_donation" class="btn btn-primary" style="width: 100%;">Submit Donation</button>
                </div>
            </form>
        </div>

        <!-- Sidebar QR Section -->
        <div>
            <div class="glass-panel" style="padding: 30px; text-align: center; position: sticky; top: 100px;">
                <h3 style="color: var(--primary-orange); margin-bottom: 15px;">Temple UPI</h3>
                
                <div style="background: white; padding: 15px; border-radius: 12px; display: inline-block; margin-bottom: 20px;">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=upi://pay?pa=temple@hdfc&pn=Trimbakeshwar&cu=INR" alt="UPI QR Code" style="width: 200px; height: 200px;">
                </div>
                
                <h4 style="margin-bottom: 5px;">UPI ID: temple@hdfc</h4>
                <p style="color: var(--text-muted); font-size: 0.85rem;">Name: Shri Trimbakeshwar Temple</p>
                
                <hr style="border: none; border-top: 1px solid var(--border-color); margin: 25px 0;">
                
                <div style="text-align: left;">
                    <h4 style="margin-bottom: 15px;"><i class="fa-solid fa-clock-rotate-left" style="color: var(--primary-orange);"></i> Recent Contributions</h4>
                    <?php if(empty($recent_donations)): ?>
                        <p style="color: var(--text-muted); font-size: 0.9rem;">No recent donations.</p>
                    <?php else: ?>
                        <?php foreach($recent_donations as $d): ?>
                            <div style="margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px solid var(--border-color);">
                                <div style="display: flex; justify-content: space-between;">
                                    <span>₹<?php echo number_format($d['amount']); ?></span>
                                    <?php 
                                        $c = 'status-' . str_replace(' ', '-', strtolower($d['status'])); 
                                        if($d['status'] === 'waiting for confirmation') $c = 'status-waiting';
                                    ?>
                                    <span class="status-badge <?php echo $c; ?>" style="font-size: 0.7rem; padding: 3px 8px;"><?php echo $d['status']; ?></span>
                                </div>
                                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;"><?php echo htmlspecialchars($d['category']); ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function updateTotal() {
    let amount = document.getElementById('donationAmount').value;
    if(!amount || amount < 0) amount = 0;
    document.getElementById('totalDisplay').innerText = '₹' + amount;
}

function previewFile(input) {
    if (input.files && input.files[0]) {
        document.getElementById('fileNameSpan').innerText = input.files[0].name;
    }
}
</script>

</body>
</html>