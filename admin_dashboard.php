<?php
session_start();
require_once __DIR__ . '/config.php';

// Check admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$success = '';
$error = '';

// Handle Appove/Decline Action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action']; // 'approve' or 'decline'
    $type = $_POST['type']; // 'darshan', 'seva', 'room', 'donation'
    $record_id = intval($_POST['record_id']);
    
    $new_status = ($action === 'approve') ? 'approved' : 'declined';
    
    $updated = false;
    
    if ($type === 'darshan') {
        $stmt = $conn->prepare("UPDATE darshan_tokens SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $record_id);
    } elseif ($type === 'seva') {
        $stmt = $conn->prepare("UPDATE seva_bookings SET payment_status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $record_id);
    } elseif ($type === 'room') {
        $stmt = $conn->prepare("UPDATE room_bookings SET payment_status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $record_id);
    } elseif ($type === 'donation') {
        $stmt = $conn->prepare("UPDATE donations SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $record_id);
    }
    
    if (isset($stmt) && $stmt->execute()) {
        $success = ucfirst($type) . " request has been $new_status successfully.";
    } else {
        $error = "Failed to update status.";
    }
}

// Fetch Pending Items
$pending_darshan = $conn->query("
    SELECT dt.*, ds.name as slot_name 
    FROM darshan_tokens dt 
    JOIN darshan_slots ds ON dt.slot_id = ds.id 
    WHERE dt.status = 'waiting for confirmation' 
    ORDER BY dt.issued_at ASC
")->fetch_all(MYSQLI_ASSOC);

$pending_sevas = $conn->query("
    SELECT sb.*, st.seva_name 
    FROM seva_bookings sb 
    JOIN seva_types st ON sb.seva_id = st.id 
    WHERE sb.payment_status = 'waiting for confirmation' 
    ORDER BY sb.created_at ASC
")->fetch_all(MYSQLI_ASSOC);

$pending_rooms = $conn->query("
    SELECT rb.*, r.name as room_name 
    FROM room_bookings rb 
    JOIN rooms r ON rb.room_id = r.id 
    WHERE rb.payment_status = 'waiting for confirmation' 
    ORDER BY rb.created_at ASC
")->fetch_all(MYSQLI_ASSOC);

$pending_donations = $conn->query("
    SELECT * FROM donations 
    WHERE status = 'waiting for confirmation' 
    ORDER BY created_at ASC
")->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Trimbakeshwar</title>
<link rel="stylesheet" href="assets/css/modern-ui.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    background-color: var(--bg-body); /* Dark theme base */
}
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 260px;
    height: 100vh;
    background: var(--bg-surface);
    border-right: 1px solid var(--border-color);
    padding: 30px 20px;
    z-index: 100;
}
.main-content {
    margin-left: 260px;
    padding: 40px;
}
.nav-menu {
    list-style: none;
    padding: 0;
    margin-top: 40px;
}
.nav-menu li a {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 12px 20px;
    color: var(--text-secondary);
    text-decoration: none;
    border-radius: 10px;
    transition: all 0.3s ease;
    margin-bottom: 10px;
}
.nav-menu li a:hover, .nav-menu li a.active {
    background: rgba(255, 107, 0, 0.1);
    color: var(--primary-orange);
}
.list-group {
    display: flex;
    flex-direction: column;
    gap: 20px;
}
.list-item {
    background: var(--bg-surface-elevated);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: stretch;
}
.list-info {
    flex: 1;
}
.list-image {
    width: 150px;
    border-radius: 8px;
    object-fit: contain;
    background: #000;
    border: 1px solid var(--border-color);
    margin-left: 20px;
    cursor: pointer;
}
.list-actions {
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 10px;
    margin-left: 20px;
    padding-left: 20px;
    border-left: 1px solid var(--border-color);
}
/* Modal Styles */
.modal {
    display: none; 
    position: fixed; 
    z-index: 1000; 
    left: 0;
    top: 0;
    width: 100%; 
    height: 100%; 
    overflow: auto; 
    background-color: rgba(0,0,0,0.9); 
    justify-content: center;
    align-items: center;
}
.modal-content {
    margin: auto;
    display: block;
    max-width: 90%;
    max-height: 90vh;
}
.close {
    position: absolute;
    top: 15px;
    right: 35px;
    color: #f1f1f1;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
}
</style>
</head>
<body>

<div class="sidebar">
    <a href="index.php" style="color:#fff; text-decoration:none; font-size:1.5rem; font-weight:700; display:block; text-align:center;">
        <i class="fa-solid fa-om" style="color:var(--primary-orange);"></i> ADMIN
    </a>
    <ul class="nav-menu">
        <li><a href="#" class="active"><i class="fa-solid fa-clipboard-check"></i> Pending Verifications</a></li>
        <li><a href="admin_simulator.php"><i class="fa-solid fa-qrcode"></i> Gateway Simulator</a></li>
        <li><a href="index.php"><i class="fa-solid fa-house"></i> View Site</a></li>
        <li><a href="logout.php" style="margin-top: 50px; color: var(--error);"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <div style="margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 class="text-gradient" style="margin-bottom: 5px;">Payment Verifications</h1>
            <p style="color: var(--text-secondary);">Review uploaded screenshots and approve or decline requests.</p>
        </div>
        <div style="text-align: right;">
            <p style="margin: 0;">Total Pending: <b style="color: var(--primary-orange);"><?php echo count($pending_darshan) + count($pending_sevas) + count($pending_rooms) + count($pending_donations); ?></b></p>
        </div>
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

    <!-- Darshan -->
    <?php if(!empty($pending_darshan)): ?>
    <div class="glass-panel" style="padding: 30px; margin-bottom: 30px;">
        <h3 style="margin-bottom: 25px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">Darshan Tickets (<?php echo count($pending_darshan); ?>)</h3>
        <div class="list-group">
            <?php foreach($pending_darshan as $d): ?>
            <div class="list-item">
                <div class="list-info">
                    <h4 style="margin-bottom: 8px;">Token #<?php echo $d['token_no']; ?> - <?php echo htmlspecialchars($d['name']); ?></h4>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 5px;"><i class="fa-solid fa-phone" style="width:20px;"></i> <?php echo htmlspecialchars($d['phone']); ?></p>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 5px;"><i class="fa-solid fa-clock" style="width:20px;"></i> <?php echo htmlspecialchars($d['slot_name']); ?></p>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 5px;"><i class="fa-solid fa-indian-rupee-sign" style="width:20px;"></i> 500.00 (Standard)</p>
                </div>
                <?php if($d['payment_screenshot']): ?>
                    <img src="<?php echo htmlspecialchars($d['payment_screenshot']); ?>" class="list-image" onclick="openModal(this.src)">
                <?php else: ?>
                    <div style="width: 150px; display:flex; align-items:center; justify-content:center; color: var(--error); margin-left: 20px;">No Screenshot</div>
                <?php endif; ?>
                <div class="list-actions">
                    <form method="POST">
                        <input type="hidden" name="type" value="darshan">
                        <input type="hidden" name="record_id" value="<?php echo $d['id']; ?>">
                        <button type="submit" name="action" value="approve" class="btn" style="background: var(--success); width: 100%; margin-bottom: 10px; color:#fff; border:none;">Approve</button>
                        <button type="submit" name="action" value="decline" class="btn btn-outline" style="border-color: var(--error); color: var(--error); width: 100%;">Decline</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>


    <!-- Sevas -->
    <?php if(!empty($pending_sevas)): ?>
    <div class="glass-panel" style="padding: 30px; margin-bottom: 30px;">
        <h3 style="margin-bottom: 25px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">Seva & Pooja (<?php echo count($pending_sevas); ?>)</h3>
        <div class="list-group">
            <?php foreach($pending_sevas as $s): ?>
            <div class="list-item">
                <div class="list-info">
                    <h4 style="margin-bottom: 8px;">ID: <?php echo $s['booking_id']; ?> - <?php echo htmlspecialchars($s['full_name']); ?></h4>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 5px;"><i class="fa-solid fa-fire-flame-curved" style="width:20px;"></i> <?php echo htmlspecialchars($s['seva_name']); ?> (<?php echo $s['people']; ?> People)</p>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 5px;"><i class="fa-regular fa-calendar" style="width:20px;"></i> <?php echo date('d M Y', strtotime($s['booking_date'])); ?></p>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 5px;"><i class="fa-solid fa-indian-rupee-sign" style="width:20px;"></i> <b style="color:var(--primary-orange);"><?php echo number_format($s['total_amount'], 2); ?></b></p>
                </div>
                <?php if($s['payment_screenshot']): ?>
                    <img src="<?php echo htmlspecialchars($s['payment_screenshot']); ?>" class="list-image" onclick="openModal(this.src)">
                <?php else: ?>
                    <div style="width: 150px; display:flex; align-items:center; justify-content:center; color: var(--error); margin-left: 20px;">No Screenshot</div>
                <?php endif; ?>
                <div class="list-actions">
                    <form method="POST">
                        <input type="hidden" name="type" value="seva">
                        <input type="hidden" name="record_id" value="<?php echo $s['id']; ?>">
                        <button type="submit" name="action" value="approve" class="btn" style="background: var(--success); width: 100%; margin-bottom: 10px; color:#fff; border:none;">Approve</button>
                        <button type="submit" name="action" value="decline" class="btn btn-outline" style="border-color: var(--error); color: var(--error); width: 100%;">Decline</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>


    <!-- Rooms -->
    <?php if(!empty($pending_rooms)): ?>
    <div class="glass-panel" style="padding: 30px; margin-bottom: 30px;">
        <h3 style="margin-bottom: 25px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">Room Reservations (<?php echo count($pending_rooms); ?>)</h3>
        <div class="list-group">
            <?php foreach($pending_rooms as $r): ?>
            <div class="list-item">
                <div class="list-info">
                    <h4 style="margin-bottom: 8px;">ID: <?php echo $r['booking_id']; ?> - <?php echo htmlspecialchars($r['full_name']); ?></h4>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 5px;"><i class="fa-solid fa-bed" style="width:20px;"></i> <?php echo htmlspecialchars($r['room_name']); ?></p>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 5px;"><i class="fa-solid fa-arrow-right-to-bracket text-success" style="width:20px;"></i> <?php echo date('d M Y', strtotime($r['checkin'])); ?> -> <i class="fa-solid fa-arrow-right-from-bracket text-error"></i> <?php echo date('d M Y', strtotime($r['checkout'])); ?></p>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 5px;"><i class="fa-solid fa-indian-rupee-sign" style="width:20px;"></i> <b style="color:var(--primary-orange);"><?php echo number_format($r['amount'], 2); ?></b></p>
                </div>
                <?php if($r['payment_screenshot']): ?>
                    <img src="<?php echo htmlspecialchars($r['payment_screenshot']); ?>" class="list-image" onclick="openModal(this.src)">
                <?php else: ?>
                    <div style="width: 150px; display:flex; align-items:center; justify-content:center; color: var(--error); margin-left: 20px;">No Screenshot</div>
                <?php endif; ?>
                <div class="list-actions">
                    <form method="POST">
                        <input type="hidden" name="type" value="room">
                        <input type="hidden" name="record_id" value="<?php echo $r['id']; ?>">
                        <button type="submit" name="action" value="approve" class="btn" style="background: var(--success); width: 100%; margin-bottom: 10px; color:#fff; border:none;">Approve</button>
                        <button type="submit" name="action" value="decline" class="btn btn-outline" style="border-color: var(--error); color: var(--error); width: 100%;">Decline</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>


    <!-- Donations -->
    <?php if(!empty($pending_donations)): ?>
    <div class="glass-panel" style="padding: 30px; margin-bottom: 30px;">
        <h3 style="margin-bottom: 25px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">Donations (<?php echo count($pending_donations); ?>)</h3>
        <div class="list-group">
            <?php foreach($pending_donations as $dn): ?>
            <div class="list-item">
                <div class="list-info">
                    <h4 style="margin-bottom: 8px;"><?php echo htmlspecialchars($dn['donor_name']); ?> <?php if($dn['anonymous']) echo '<span class="status-badge" style="font-size:0.7rem;">Anonymous</span>'; ?></h4>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 5px;"><i class="fa-solid fa-tags" style="width:20px;"></i> <?php echo htmlspecialchars($dn['category']); ?> - <?php echo htmlspecialchars($dn['purpose']); ?></p>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 5px;"><i class="fa-solid fa-envelope" style="width:20px;"></i> <?php echo htmlspecialchars($dn['email']); ?></p>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 5px;"><i class="fa-solid fa-indian-rupee-sign" style="width:20px;"></i> <b style="color:var(--primary-orange);"><?php echo number_format($dn['amount'], 2); ?></b></p>
                </div>
                <?php if($dn['payment_screenshot']): ?>
                    <img src="<?php echo htmlspecialchars($dn['payment_screenshot']); ?>" class="list-image" onclick="openModal(this.src)">
                <?php else: ?>
                    <div style="width: 150px; display:flex; align-items:center; justify-content:center; color: var(--error); margin-left: 20px;">No Screenshot</div>
                <?php endif; ?>
                <div class="list-actions">
                    <form method="POST">
                        <input type="hidden" name="type" value="donation">
                        <input type="hidden" name="record_id" value="<?php echo $dn['id']; ?>">
                        <button type="submit" name="action" value="approve" class="btn" style="background: var(--success); width: 100%; margin-bottom: 10px; color:#fff; border:none;">Approve</button>
                        <button type="submit" name="action" value="decline" class="btn btn-outline" style="border-color: var(--error); color: var(--error); width: 100%;">Decline</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if(empty($pending_darshan) && empty($pending_sevas) && empty($pending_rooms) && empty($pending_donations)): ?>
        <div class="glass-panel" style="padding: 60px; text-align: center;">
            <i class="fa-solid fa-clipboard-check" style="font-size: 4rem; color: var(--success); margin-bottom: 20px;"></i>
            <h2>All Caught Up!</h2>
            <p style="color: var(--text-secondary);">There are no pending requests for verification right now.</p>
        </div>
    <?php endif; ?>

</div>

<!-- Modal -->
<div id="imageModal" class="modal">
  <span class="close" onclick="closeModal()">&times;</span>
  <img class="modal-content" id="img01">
</div>

<script>
function openModal(src) {
    document.getElementById("imageModal").style.display = "flex";
    document.getElementById("img01").src = src;
}
function closeModal() {
    document.getElementById("imageModal").style.display = "none";
}
</script>

</body>
</html>