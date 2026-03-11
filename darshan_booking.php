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

// Get darshan slots
$slots_result = $conn->query("SELECT * FROM darshan_slots ORDER BY start_time");
$darshan_slots = $slots_result->fetch_all(MYSQLI_ASSOC);

// Get recent tokens for this user
$tokens_stmt = $conn->prepare("
    SELECT dt.*, ds.name as slot_name 
    FROM darshan_tokens dt 
    JOIN darshan_slots ds ON dt.slot_id = ds.id 
    WHERE dt.name = ?
    ORDER BY dt.issued_at DESC 
    LIMIT 5
");
$tokens_stmt->bind_param("s", $user['name']);
$tokens_stmt->execute();
$tokens_result = $tokens_stmt->get_result();
$recent_tokens = $tokens_result->fetch_all(MYSQLI_ASSOC);

// Handle booking request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_darshan'])) {
    $slot_id = intval($_POST['slot_id']);
    
    // Validate slot exists
    $slot_check = $conn->prepare("SELECT * FROM darshan_slots WHERE id = ?");
    $slot_check->bind_param("i", $slot_id);
    $slot_check->execute();
    $slot_result = $slot_check->get_result();
    
    if ($slot_result->num_rows === 0) {
        $error = "Invalid darshan slot selected!";
    } else {
        $slot = $slot_result->fetch_assoc();
        
        // Handle file upload
        $screenshot_path = null;
        if (isset($_FILES['screenshot']) && $_FILES['screenshot']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/payments/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            
            $file_ext = strtolower(pathinfo($_FILES['screenshot']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (in_array($file_ext, $allowed)) {
                $new_filename = 'darshan_' . time() . '_' . $user_id . '.' . $file_ext;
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
            // Get next token number
            $token_stmt = $conn->prepare("SELECT COALESCE(MAX(token_no), 0) + 1 as next_token FROM darshan_tokens WHERE slot_id = ?");
            $token_stmt->bind_param("i", $slot_id);
            $token_stmt->execute();
            $token_result = $token_stmt->get_result();
            $next_token = $token_result->fetch_assoc()['next_token'];
            
            // Book the token
            $book_stmt = $conn->prepare("
                INSERT INTO darshan_tokens (slot_id, name, phone, token_no, status, payment_screenshot) 
                VALUES (?, ?, ?, ?, 'waiting for confirmation', ?)
            ");
            $book_stmt->bind_param(
                "issis",
                $slot_id,
                $user['name'],
                $user['phone'],
                $next_token,
                $screenshot_path
            );
            
            if ($book_stmt->execute()) {
                $success = "Darshan ticket booked! Token #$next_token. We will verify your payment and confirm soon.";
                
                // Refresh recent tokens
                $tokens_stmt->execute();
                $recent_tokens = $tokens_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            } else {
                $error = "Failed to book token. Please try again.";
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
<title>Book VIP Darshan - Trimbakeshwar</title>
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
        <h1 class="text-gradient" style="font-size: 2.5rem;"><i class="fa-solid fa-hands-praying"></i> Book Darshan</h1>
        <p style="color: var(--text-secondary);">Select a slot, scan the QR code to pay standard VIP fees (₹500), and upload the screenshot.</p>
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
        <div>
            <h2 style="color: var(--primary-orange); border-bottom: 1px solid var(--border-color); padding-bottom: 15px; margin-bottom: 20px;">Available Slots</h2>
            
            <div style="display: grid; gap: 20px;">
                <?php foreach($darshan_slots as $slot): 
                    // Get token count for this slot
                    $count_stmt = $conn->prepare("SELECT COUNT(*) as token_count FROM darshan_tokens WHERE slot_id = ?");
                    $count_stmt->bind_param("i", $slot['id']);
                    $count_stmt->execute();
                    $token_count = $count_stmt->get_result()->fetch_assoc()['token_count'];
                    $available = $slot['capacity'] - $token_count + 500; // Adding a dummy buffer if capacity was limited
                ?>
                <div class="glass-panel" style="padding: 20px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h3 style="margin-bottom: 5px;"><?php echo htmlspecialchars($slot['name']); ?></h3>
                        <p style="color: var(--primary-orange); font-weight: 500;">
                            <i class="fa-regular fa-clock"></i> 
                            <?php echo date("g:i A", strtotime($slot['start_time'])); ?> - <?php echo date("g:i A", strtotime($slot['end_time'])); ?>
                        </p>
                    </div>
                    
                    <button class="btn btn-outline" onclick="selectSlot(<?php echo $slot['id']; ?>, '<?php echo htmlspecialchars($slot['name']); ?>')">
                        Select Slot
                    </button>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Form appears after slot selection -->
            <div id="bookingForm" class="glass-panel animate-fade-in" style="display: none; padding: 30px; margin-top: 30px;">
                <h3 style="margin-bottom: 20px;">Complete Ticket Payment</h3>
                <p style="color: var(--text-secondary); margin-bottom: 20px;">You selected <b id="selectedSlotName" style="color: var(--text-primary);"></b>. Total amount: <b style="color: var(--primary-orange);">₹500</b></p>
                
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="slot_id" id="hiddenSlotId">
                    
                    <div class="form-group">
                        <label class="form-label">Upload Payment Screenshot *</label>
                        <div class="file-upload-wrapper">
                            <input type="file" name="screenshot" accept="image/png, image/jpeg, image/webp" class="file-upload-input" required onchange="previewFile(this)">
                            <div class="file-upload-view">
                                <i class="fa-solid fa-cloud-arrow-up file-upload-icon"></i>
                                <span style="font-weight: 500;" id="fileNameSpan">Drag and drop or click to browse</span>
                                <span style="font-size: 0.85rem; color: var(--text-muted);">JPG, PNG, WEBP allowed</span>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" name="book_darshan" class="btn btn-primary" style="width: 100%;">Submit for Confirmation</button>
                </form>
            </div>
        </div>

        <!-- Sidebar QR Section -->
        <div>
            <div class="glass-panel" style="padding: 30px; text-align: center; position: sticky; top: 100px;">
                <h3 style="color: var(--primary-orange); margin-bottom: 15px;">Scan to Pay</h3>
                <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 20px;">Use any UPI App to pay the VIP Darshan booking amount.</p>
                
                <div style="background: white; padding: 15px; border-radius: 12px; display: inline-block; margin-bottom: 20px;">
                    <!-- Placeholder QR Image (in a real app, output base64 SVG or an uploaded image of the QR) -->
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=upi://pay?pa=temple@ybl&pn=Trimbakeshwar&am=500&cu=INR" alt="UPI QR Code" style="width: 200px; height: 200px;">
                </div>
                
                <h4 style="margin-bottom: 5px;">UPI ID: temple@yhfdc</h4>
                <p style="color: var(--text-muted); font-size: 0.85rem;">Name: Shri Trimbakeshwar Temple</p>
                
                <hr style="border: none; border-top: 1px solid var(--border-color); margin: 25px 0;">
                
                <div style="text-align: left;">
                    <h4 style="margin-bottom: 15px;"><i class="fa-solid fa-clipboard-list" style="color: var(--primary-orange);"></i> Recent Tokens</h4>
                    <?php if(empty($recent_tokens)): ?>
                        <p style="color: var(--text-muted); font-size: 0.9rem;">No recent bookings.</p>
                    <?php else: ?>
                        <?php foreach($recent_tokens as $t): ?>
                            <div style="margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px solid var(--border-color);">
                                <div style="display: flex; justify-content: space-between;">
                                    <span>Token #<?php echo $t['token_no']; ?></span>
                                    <?php 
                                        $c = 'status-' . str_replace(' ', '-', strtolower($t['status'])); 
                                        if($t['status'] === 'waiting for confirmation') $c = 'status-waiting';
                                    ?>
                                    <span class="status-badge <?php echo $c; ?>" style="font-size: 0.7rem; padding: 3px 8px;"><?php echo $t['status']; ?></span>
                                </div>
                                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;"><?php echo $t['slot_name']; ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function selectSlot(id, name) {
    document.getElementById('hiddenSlotId').value = id;
    document.getElementById('selectedSlotName').innerText = name;
    document.getElementById('bookingForm').style.display = 'block';
    // Scroll to form
    document.getElementById('bookingForm').scrollIntoView({behavior: 'smooth', block: 'center'});
}

function previewFile(input) {
    if (input.files && input.files[0]) {
        document.getElementById('fileNameSpan').innerText = input.files[0].name;
    }
}
</script>

</body>
</html>