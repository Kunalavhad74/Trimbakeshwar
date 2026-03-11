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

// Get available rooms from init_db equivalent structure


$rooms_result = $conn->query("SELECT * FROM rooms ORDER BY price ASC");
$rooms = $rooms_result->fetch_all(MYSQLI_ASSOC);

// Get recent bookings
$recent_stmt = $conn->prepare("
    SELECT rb.*, r.name as room_name 
    FROM room_bookings rb 
    JOIN rooms r ON rb.room_id = r.id 
    WHERE rb.email = ? 
    ORDER BY rb.created_at DESC 
    LIMIT 5
");
$recent_stmt->bind_param("s", $user['email']);
$recent_stmt->execute();
$recent_bookings = $recent_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_room'])) {
    $room_id = intval($_POST['room_id']);
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    
    $checkin_date = new DateTime($checkin);
    $checkout_date = new DateTime($checkout);
    $days = $checkout_date->diff($checkin_date)->days;
    
    if ($days <= 0) {
        $error = "Checkout date must be after check-in date.";
    } else {
        $price = 0;
        foreach($rooms as $r) {
            if($r['id'] == $room_id) $price = $r['price'];
        }
        
        $total_amount = $price * $days;
        $booking_id = 'ROOM' . date('Ymd') . rand(100, 999);
        
        // Handle file upload
        $screenshot_path = null;
        if (isset($_FILES['screenshot']) && $_FILES['screenshot']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/payments/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            
            $file_ext = strtolower(pathinfo($_FILES['screenshot']['name'], PATHINFO_EXTENSION));
            if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $new_filename = 'room_' . time() . '_' . $user_id . '.' . $file_ext;
                $target_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['screenshot']['tmp_name'], $target_path)) {
                    $screenshot_path = $target_path;
                } else {
                    $error = "Failed to upload screenshot.";
                }
            } else {
                $error = "Invalid file type.";
            }
        } else {
            $error = "Payment screenshot is required.";
        }
        
        if (empty($error)) {
            $stmt = $conn->prepare("
                INSERT INTO room_bookings 
                (booking_id, full_name, phone, email, room_id, checkin, checkout, amount, payment_status, payment_screenshot) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'waiting for confirmation', ?)
            ");
            
            $stmt->bind_param("ssssissds", $booking_id, $user['name'], $user['phone'], $user['email'], $room_id, $checkin, $checkout, $total_amount, $screenshot_path);
            
            if ($stmt->execute()) {
                $success = "Room booked successfully! Booking ID: $booking_id. Status: Waiting for confirmation.";
                $recent_stmt->execute();
                $recent_bookings = $recent_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            } else {
                $error = "Failed to submit booking.";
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
<title>Book Accommodations - Trimbakeshwar</title>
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
        <h1 class="text-gradient" style="font-size: 2.5rem;"><i class="fa-solid fa-bed"></i> Accommodations</h1>
        <p style="color: var(--text-secondary);">Reserve a room within the temple premises for a peaceful stay.</p>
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
        
        <div class="glass-panel" style="padding: 30px;">
            <h3 style="margin-bottom: 20px; color: var(--primary-orange);">Stay Details</h3>
            
            <form method="POST" enctype="multipart/form-data">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">Check-in Date *</label>
                        <input type="date" name="checkin" id="checkin" class="form-control" required min="<?php echo date('Y-m-d'); ?>" onchange="calculateTotal()">
                    </div>
                    <div class="form-group" style="margin: 0;">
                        <label class="form-label">Check-out Date *</label>
                        <input type="date" name="checkout" id="checkout" class="form-control" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" onchange="calculateTotal()">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Select Room Type *</label>
                    <div style="background: var(--bg-surface-elevated); border: 1px solid var(--border-color); border-radius: 10px;">
                        <?php foreach($rooms as $room): ?>
                        <label style="display: flex; justify-content: space-between; padding: 15px; border-bottom: 1px solid #333; cursor: pointer;">
                            <div style="display: flex; gap: 15px; align-items: center;">
                                <input type="radio" name="room_id" value="<?php echo $room['id']; ?>" data-price="<?php echo $room['price']; ?>" required onchange="calculateTotal()">
                                <div>
                                    <div style="font-weight: 600;"><?php echo htmlspecialchars($room['name']); ?></div>
                                </div>
                            </div>
                            <div style="color: var(--success); font-weight: 600;">₹<?php echo $room['price']; ?>/night</div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="form-group animate-fade-in" id="paymentSection" style="display: none; margin-top: 30px; border-top: 1px dashed var(--border-color); padding-top: 20px;">
                    <h4 style="margin-bottom: 15px;">Total Base Amount: <span id="totalDisplay" style="color: var(--primary-orange); font-size: 1.5rem;">₹0</span></h4>
                    <p style="color: var(--text-secondary); margin-bottom: 15px; font-size: 0.9rem;">Scan the QR, pay the base amount for your stay, and upload the screenshot.</p>
                    
                    <label class="form-label">Upload Payment Screenshot *</label>
                    <div class="file-upload-wrapper">
                        <input type="file" name="screenshot" accept="image/png, image/jpeg, image/webp" class="file-upload-input" required onchange="previewFile(this)">
                        <div class="file-upload-view">
                            <i class="fa-solid fa-cloud-arrow-up file-upload-icon"></i>
                            <span style="font-weight: 500;" id="fileNameSpan">Drag and drop or click</span>
                        </div>
                    </div>
                    
                    <button type="submit" name="book_room" class="btn btn-primary" style="width: 100%;">Complete Booking</button>
                </div>
            </form>
        </div>

        <div>
            <div class="glass-panel" style="padding: 30px; text-align: center; position: sticky; top: 100px;">
                <h3 style="color: var(--primary-orange); margin-bottom: 15px;">Temple UPI</h3>
                
                <div style="background: white; padding: 15px; border-radius: 12px; display: inline-block; margin-bottom: 20px;">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=upi://pay?pa=temple@hdfc&pn=Trimbakeshwar&cu=INR" alt="UPI QR Code" style="width: 200px; height: 200px;">
                </div>
                
                <h4 style="margin-bottom: 5px;">UPI ID: temple@hdfc</h4>
                
                <hr style="border: none; border-top: 1px solid var(--border-color); margin: 25px 0;">
                
                <div style="text-align: left;">
                    <h4 style="margin-bottom: 15px;"><i class="fa-solid fa-list" style="color: var(--primary-orange);"></i> Recent Rooms</h4>
                    <?php if(empty($recent_bookings)): ?>
                        <p style="color: var(--text-muted); font-size: 0.9rem;">No room bookings.</p>
                    <?php else: ?>
                        <?php foreach($recent_bookings as $b): ?>
                            <div style="margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px solid var(--border-color);">
                                <div style="display: flex; justify-content: space-between;">
                                    <span><?php echo htmlspecialchars($b['room_name']); ?></span>
                                    <?php 
                                        $status = strtolower($b['payment_status']);
                                        $c = 'status-' . str_replace(' ', '-', $status); 
                                        if($status === 'waiting for confirmation') $c = 'status-waiting';
                                    ?>
                                    <span class="status-badge <?php echo $c; ?>" style="font-size: 0.7rem; padding: 3px 8px;"><?php echo $b['payment_status']; ?></span>
                                </div>
                                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;"><?php echo date('d M Y', strtotime($b['checkin'])); ?> -> <?php echo date('d M Y', strtotime($b['checkout'])); ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function calculateTotal() {
    let radios = document.getElementsByName('room_id');
    let price = 0;
    for(let i = 0; i < radios.length; i++) {
        if(radios[i].checked) {
            price = parseFloat(radios[i].getAttribute('data-price'));
            break;
        }
    }
    
    let checkin = document.getElementById('checkin').value;
    let checkout = document.getElementById('checkout').value;
    
    if(price > 0 && checkin && checkout) {
        let d1 = new Date(checkin);
        let d2 = new Date(checkout);
        let diffTime = Math.abs(d2 - d1);
        let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); 
        if (diffDays <= 0) diffDays = 1;
        
        document.getElementById('paymentSection').style.display = 'block';
        document.getElementById('totalDisplay').innerText = '₹' + (price * diffDays);
    }
}

function previewFile(input) {
    if (input.files && input.files[0]) {
        document.getElementById('fileNameSpan').innerText = input.files[0].name;
    }
}
</script>

</body>
</html>
