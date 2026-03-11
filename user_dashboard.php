<?php
session_start();
require_once __DIR__ . '/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_role = $_SESSION['role'];

$user_stmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$email = $user_stmt->get_result()->fetch_assoc()['email'];

// Fetch Darshan Bookings
$darshan_stmt = $conn->prepare("
    SELECT dt.*, ds.name as slot_name 
    FROM darshan_tokens dt 
    JOIN darshan_slots ds ON dt.slot_id = ds.id 
    WHERE dt.name = ? 
    ORDER BY dt.issued_at DESC
");
$darshan_stmt->bind_param("s", $user_name);
$darshan_stmt->execute();
$darshan_bookings = $darshan_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Fetch Seva Bookings
$seva_stmt = $conn->prepare("
    SELECT sb.*, st.seva_name 
    FROM seva_bookings sb 
    JOIN seva_types st ON sb.seva_id = st.id 
    WHERE sb.email = ? 
    ORDER BY sb.created_at DESC
");
$seva_stmt->bind_param("s", $email);
$seva_stmt->execute();
$seva_bookings = $seva_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Fetch Room Bookings
$room_stmt = $conn->prepare("
    SELECT rb.*, r.name as room_name 
    FROM room_bookings rb 
    JOIN rooms r ON rb.room_id = r.id 
    WHERE rb.email = ? 
    ORDER BY rb.created_at DESC
");
$room_stmt->bind_param("s", $email);
$room_stmt->execute();
$room_bookings = $room_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Fetch Donations
$donation_stmt = $conn->prepare("
    SELECT amount, category, status, created_at, transaction_id 
    FROM donations 
    WHERE email = ? 
    ORDER BY created_at DESC
");
$donation_stmt->bind_param("s", $email);
$donation_stmt->execute();
$donations = $donation_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Status color helper
function getStatusClass($status) {
    $s = strtolower($status);
    if (strpos($s, 'wait') !== false || strpos($s, 'pending') !== false) return 'status-waiting';
    if (strpos($s, 'approv') !== false || strpos($s, 'complet') !== false) return 'status-approved';
    if (strpos($s, 'declin') !== false || strpos($s, 'fail') !== false) return 'status-declined';
    return 'status-waiting';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Dashboard - Trimbakeshwar</title>
<link rel="stylesheet" href="assets/css/modern-ui.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
}
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid var(--border-color);
    padding-bottom: 15px;
    margin-bottom: 20px;
}
.card-header h3 {
    margin: 0;
    color: var(--primary-orange);
    display: flex;
    align-items: center;
    gap: 10px;
}
.item-row {
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 15px;
    transition: transform 0.3s;
}
.item-row:hover {
    transform: translateX(5px);
    border-color: var(--primary-orange-glow);
}
.item-title {
    font-weight: 600;
    font-size: 1.1rem;
    margin-bottom: 5px;
}
.item-meta {
    font-size: 0.85rem;
    color: var(--text-muted);
}
.empty-state {
    text-align: center;
    padding: 30px;
    color: var(--text-muted);
}
</style>
</head>
<body>

<nav class="glass-nav">
    <div class="container" style="display:flex; justify-content:space-between; align-items:center; padding: 15px 0;">
        <a href="index.php" style="color:#fff; text-decoration:none; font-size:1.5rem; font-weight:700;">
            <i class="fa-solid fa-om" style="color:var(--primary-orange);"></i> TRIMBAKESHWAR
        </a>
        <div style="display:flex; gap:20px; align-items:center;">
            <a href="index.php" class="nav-link">Home</a>
            <span style="color: var(--text-secondary); margin-left:15px; padding-left:15px; border-left:1px solid var(--border-color);">
                Hello, <b><?php echo htmlspecialchars($user_name); ?></b>
            </span>
            <?php if($user_role === 'admin'): ?>
                <a href="admin_dashboard.php" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.85rem;">Admin Panel</a>
            <?php endif; ?>
            <a href="logout.php" class="btn btn-outline" style="border-color: var(--text-muted); color: var(--text-muted); padding: 6px 12px;">Logout</a>
        </div>
    </div>
</nav>

<div class="container" style="margin-top: 40px; margin-bottom: 60px;">
    
    <h1 class="text-gradient" style="margin-bottom: 30px; font-size: 2.5rem;">My Dashboard</h1>

    <!-- Entry QR Pass Section -->
    <div class="card animate-fade-in" style="margin-bottom: 40px; text-align: center; border: 2px solid var(--primary-orange); box-shadow: 0 0 20px var(--primary-orange-glow);">
        <div class="card-header" style="justify-content: center; border-bottom: none; padding-bottom: 0;">
            <h3 style="font-size: 1.8rem;">Your Temple Entry Pass</h3>
        </div>
        <div style="padding: 20px;">
            <p style="color: var(--text-secondary); margin-bottom: 20px; font-size: 1.1rem;">Show this QR code at the entry gate for scanning.</p>
            <div style="background: white; padding: 15px; display: inline-block; border-radius: 10px; margin-bottom: 10px;">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?php echo urlencode($email); ?>" alt="Entry QR Code" style="display: block;">
            </div>
            <p style="color: var(--text-muted); font-family: monospace; font-size: 1rem;"><?php echo htmlspecialchars($email); ?></p>
        </div>
    </div>

    <div class="glass-panel" style="padding: 30px; margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 class="text-gradient" style="font-size: 2.2rem; margin-bottom: 5px;">My Reservations & Bookings</h1>
            <p style="color: var(--text-secondary); margin: 0;">Track the confirmation status of all your prayers and stays.</p>
        </div>
        <a href="index.php" class="btn btn-primary"><i class="fa-solid fa-plus" style="margin-right: 8px;"></i> New Booking</a>
    </div>

    <div class="dashboard-grid">
        
        <!-- Darshan Panel -->
        <div class="glass-panel" style="padding: 25px;">
            <div class="card-header">
                <h3><i class="fa-solid fa-hands-praying"></i> Darshan Tickets</h3>
            </div>
            
            <?php if(empty($darshan_bookings)): ?>
                <div class="empty-state">No Darshan tickets found.</div>
            <?php else: ?>
                <?php foreach($darshan_bookings as $b): ?>
                    <div class="item-row">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <div>
                                <div class="item-title">Token #<?php echo $b['token_no']; ?></div>
                                <div class="item-meta"><?php echo htmlspecialchars($b['slot_name']); ?></div>
                                <div class="item-meta" style="margin-top: 5px;"><i class="fa-regular fa-calendar"></i> Booked: <?php echo date('d M Y, h:i A', strtotime($b['issued_at'])); ?></div>
                            </div>
                            <span class="status-badge <?php echo getStatusClass($b['status']); ?>"><?php echo htmlspecialchars($b['status']); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Seva Panel -->
        <div class="glass-panel" style="padding: 25px;">
            <div class="card-header">
                <h3><i class="fa-solid fa-fire-flame-curved"></i> Pooja & Sevas</h3>
            </div>
            
            <?php if(empty($seva_bookings)): ?>
                <div class="empty-state">No Seva bookings found.</div>
            <?php else: ?>
                <?php foreach($seva_bookings as $b): ?>
                    <div class="item-row">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <div>
                                <div class="item-title"><?php echo htmlspecialchars($b['seva_name']); ?></div>
                                <div class="item-meta">ID: <?php echo $b['booking_id']; ?> (<?php echo $b['people']; ?> Persons)</div>
                                <div class="item-meta" style="margin-top: 5px;"><i class="fa-regular fa-calendar"></i> Schedule: <?php echo date('d M Y', strtotime($b['booking_date'])); ?></div>
                            </div>
                            <span class="status-badge <?php echo getStatusClass($b['payment_status']); ?>"><?php echo htmlspecialchars($b['payment_status']); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Accommodation Panel -->
        <div class="glass-panel" style="padding: 25px;">
            <div class="card-header">
                <h3><i class="fa-solid fa-bed"></i> Accommodations</h3>
            </div>
            
            <?php if(empty($room_bookings)): ?>
                <div class="empty-state">No room reservations found.</div>
            <?php else: ?>
                <?php foreach($room_bookings as $b): ?>
                    <div class="item-row">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <div>
                                <div class="item-title"><?php echo htmlspecialchars($b['room_name']); ?></div>
                                <div class="item-meta">ID: <?php echo $b['booking_id']; ?></div>
                                <div class="item-meta" style="margin-top: 5px;">
                                    <i class="fa-solid fa-arrow-right-to-bracket text-success"></i> <?php echo date('d M', strtotime($b['checkin'])); ?> 
                                    <i class="fa-solid fa-arrow-right-from-bracket text-error"></i> <?php echo date('d M Y', strtotime($b['checkout'])); ?>
                                </div>
                            </div>
                            <span class="status-badge <?php echo getStatusClass($b['payment_status']); ?>"><?php echo htmlspecialchars($b['payment_status']); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Donations Panel -->
        <div class="glass-panel" style="padding: 25px;">
            <div class="card-header">
                <h3><i class="fa-solid fa-hand-holding-heart"></i> Temple Donations</h3>
            </div>
            
            <?php if(empty($donations)): ?>
                <div class="empty-state">No donations found.</div>
            <?php else: ?>
                <?php foreach($donations as $b): ?>
                    <div class="item-row">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <div>
                                <div class="item-title">₹<?php echo number_format($b['amount']); ?></div>
                                <div class="item-meta">Category: <?php echo htmlspecialchars($b['category']); ?></div>
                                <div class="item-meta" style="margin-top: 5px;"><i class="fa-regular fa-clock"></i> <?php echo date('d M Y, h:i A', strtotime($b['created_at'])); ?></div>
                            </div>
                            <span class="status-badge <?php echo getStatusClass($b['status']); ?>"><?php echo htmlspecialchars($b['status']); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
    </div>
</div>

</body>
</html>
