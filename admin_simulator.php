<?php
session_start();
require_once __DIR__ . '/config.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";
$messageType = "";

// Handle Form Submission for scanning
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $email = trim($_POST['email']);
    $action = $_POST['action']; // 'entered' or 'exited'
    
    if (empty($email) && $action === 'entered') {
        $email = "guest_" . uniqid() . "@anon.local";
    }
    
    if (empty($email)) {
        $message = "An email or ID is required to mark someone as exited.";
        $messageType = "error";
    } else {
        $email = $conn->real_escape_string($email);
        
        // Check if the email exists in users
        $userCheck = $conn->query("SELECT id, name FROM users WHERE email = '$email'");
        $userName = strpos($email, '@anon.local') !== false ? "Anonymous Guest" : "Guest Devotee";
        if ($userCheck->num_rows > 0) {
            $user = $userCheck->fetch_assoc();
            $userName = $user['name'];
        }
    
        // Insert log
        $stmt = $conn->prepare("INSERT INTO temple_entry_logs (user_email, status) VALUES (?, ?)");
        $stmt->bind_param("ss", $email, $action);
        if ($stmt->execute()) {
            $displayEmail = strpos($email, '@anon.local') !== false ? "(No ID)" : "($email)";
            $message = "Successfully marked {$userName} {$displayEmail} as <strong>$action</strong>.";
            $messageType = "success";
        } else {
            $message = "Error logging entry.";
            $messageType = "error";
        }
    }
}

// Fetch realtime statistics
// Total Entered Today (from midnight)
$enteredTodayQuery = $conn->query("SELECT COUNT(*) as count FROM temple_entry_logs WHERE status = 'entered' AND DATE(timestamp) = CURDATE()");
$enteredToday = $enteredTodayQuery->fetch_assoc()['count'];

// Total Exited Today
$exitedTodayQuery = $conn->query("SELECT COUNT(*) as count FROM temple_entry_logs WHERE status = 'exited' AND DATE(timestamp) = CURDATE()");
$exitedToday = $exitedTodayQuery->fetch_assoc()['count'];

// Currently in Temple (Approximation based on Entered vs Exited today)
$currentInTemple = max(0, $enteredToday - $exitedToday);

// Recent Logs
$logs = $conn->query("
    SELECT t.*, u.name 
    FROM temple_entry_logs t
    LEFT JOIN users u ON t.user_email = u.email
    ORDER BY t.timestamp DESC LIMIT 10
");

// Currently Inside Users
$inTempleQuery = $conn->query("
    SELECT t1.user_email, t1.timestamp, IFNULL(u.name, 'Guest Devotee') as name
    FROM temple_entry_logs t1
    LEFT JOIN users u ON t1.user_email = u.email
    WHERE t1.timestamp = (
        SELECT MAX(t2.timestamp) 
        FROM temple_entry_logs t2 
        WHERE t2.user_email = t1.user_email AND DATE(t2.timestamp) = CURDATE()
    ) AND t1.status = 'entered'
    ORDER BY t1.timestamp DESC
");
$currentInTemple = $inTempleQuery->num_rows;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Simulator - Entry Gateway</title>
    <link rel="stylesheet" href="assets/css/modern-ui.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: rgba(18, 18, 18, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 30px;
            text-align: center;
        }
        .stat-card h3 {
            color: var(--text-secondary);
            font-size: 1.1rem;
            margin-bottom: 15px;
        }
        .stat-card .number {
            font-size: 3rem;
            font-weight: bold;
            color: var(--primary-orange);
            text-shadow: 0 0 10px var(--primary-orange-glow);
        }
        .scanner-panel {
            background: rgba(18, 18, 18, 0.6);
            border: 1px solid var(--primary-orange);
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            max-width: 600px;
            margin: 0 auto 40px;
            box-shadow: 0 0 20px rgba(255, 107, 0, 0.1);
        }
        .scan-actions {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 20px;
        }
        .scan-actions button {
            flex: 1;
            padding: 15px;
            font-size: 1.2rem;
            gap: 10px;
        }
        .btn-enter {
            background: linear-gradient(135deg, #10b981, #059669);
        }
        .btn-exit {
            background: linear-gradient(135deg, #ef4444, #b91c1c);
        }
        .msg-box {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        .msg-success { background: rgba(16, 185, 129, 0.2); border: 1px solid #10b981; color: #10b981; }
        .msg-error { background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; color: #ef4444; }
        
        .logs-table {
            width: 100%;
            border-collapse: collapse;
        }
        .logs-table th, .logs-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        .logs-table tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }
        
        .badge.entered { background-color: rgba(16, 185, 129, 0.2); color: #10b981; border: 1px solid #10b981; }
        .badge.exited { background-color: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444; }
    </style>
</head>
<body>

<nav class="glass-nav">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 0;">
        <a href="index.php" style="font-size: 1.5rem; font-weight: 700; color: #fff; text-decoration: none;">
            <i class="fa-solid fa-om" style="color: var(--primary-orange);"></i> TRIMBAKESHWAR ADMIN
        </a>
        <div style="display: flex; gap: 20px; align-items: center;">
            <a href="admin_dashboard.php" class="nav-link">Dashboard</a>
            <a href="admin_simulator.php" class="nav-link active">Gateway Simulator</a>
            <a href="logout.php" class="btn btn-outline" style="border-color: #ff4b4b; color: #ff4b4b;">Logout</a>
        </div>
    </div>
</nav>

<div class="container" style="margin-top: 120px; margin-bottom: 60px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 class="text-gradient" style="font-size: 2.5rem;"><i class="fa-solid fa-qrcode" style="margin-right: 15px;"></i> QR Entry Simulator</h1>
        <p style="color: var(--text-secondary);">Simulates the scanning of User Dashboard QR Codes</p>
    </div>

    <!-- Live Statistics -->
    <div class="stats-grid animate-fade-in">
        <div class="stat-card">
            <h3><i class="fa-solid fa-door-open"></i> Total Entered Today</h3>
            <div class="number"><?php echo $enteredToday; ?></div>
        </div>
        <div class="stat-card" style="border-color: var(--primary-orange); box-shadow: 0 0 15px var(--primary-orange-glow);">
            <h3 style="color: var(--primary-orange);"><i class="fa-solid fa-users"></i> Currently in Temple</h3>
            <div class="number"><?php echo $currentInTemple; ?></div>
        </div>
        <div class="stat-card">
            <h3><i class="fa-solid fa-door-closed"></i> Total Exited Today</h3>
            <div class="number"><?php echo $exitedToday; ?></div>
        </div>
    </div>

    <!-- Scanner Interface -->
    <div class="scanner-panel animate-fade-in" style="animation-delay: 0.1s;">
        <h2 style="margin-bottom: 10px; color: #fff;">Manual Scanner Override</h2>
        <p style="color: var(--text-secondary); margin-bottom: 30px;">Input the decoded email address from a user's QR code manually below to log their entry/exit.</p>

        <?php if($message): ?>
            <div class="msg-box msg-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="admin_simulator.php">
            <div class="form-group">
                <input type="text" name="email" class="form-control" placeholder="Scan Email (Leave blank for Anonymous Entry)..." style="text-align: center; font-size: 1.2rem; padding: 20px;">
            </div>
            <div class="scan-actions">
                <button type="submit" name="action" value="entered" class="btn btn-enter"><i class="fa-solid fa-arrow-right-to-bracket"></i> Mark Entered</button>
                <button type="submit" name="action" value="exited" class="btn btn-exit"><i class="fa-solid fa-arrow-right-from-bracket"></i> Mark Exited</button>
            </div>
        </form>
    </div>

    <!-- Bottom Layout: Recent Logs & Active Roster -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <!-- Recent Logs -->
        <div class="card animate-fade-in" style="animation-delay: 0.2s;">
            <div class="card-header">
                <h3><i class="fa-solid fa-list" style="margin-right: 10px;"></i> Recent Gateway Scans</h3>
            </div>
            <div style="padding: 20px;">
                <?php if ($logs && $logs->num_rows > 0): ?>
                    <table class="logs-table">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Devotee Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($log = $logs->fetch_assoc()): ?>
                                <tr>
                                    <td style="color: var(--text-secondary);"><?php echo date('h:i A', strtotime($log['timestamp'])); ?></td>
                                    <td>
                                        <div style="font-weight: 500; color: #fff;"><?php echo htmlspecialchars($log['name'] ?? 'Guest Devotee'); ?></div>
                                        <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars($log['user_email']); ?></div>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $log['status']; ?>" style="display: inline-block; padding: 5px 15px; border-radius: 20px; font-size: 0.85rem; text-transform: uppercase; font-weight: bold;">
                                            <?php echo $log['status']; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-clipboard-list"></i>
                        <p>No scans logged today yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Active Roster -->
        <div class="card animate-fade-in" style="animation-delay: 0.3s; border-color: var(--primary-orange);">
            <div class="card-header" style="border-bottom-color: rgba(255, 107, 0, 0.2);">
                <h3 style="color: var(--primary-orange);"><i class="fa-solid fa-people-group" style="margin-right: 10px;"></i> Currently Inside</h3>
            </div>
            <div style="padding: 20px;">
                <?php if ($inTempleQuery && $inTempleQuery->num_rows > 0): ?>
                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <?php while ($person = $inTempleQuery->fetch_assoc()): ?>
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px; background: rgba(255,255,255,0.02); border: 1px solid var(--border-color); border-radius: 8px;">
                                <div style="display: flex; align-items: center; gap: 15px;">
                                    <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--bg-surface); display: flex; align-items: center; justify-content: center; color: var(--primary-orange);">
                                        <i class="fa-solid fa-user"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 500; color: #fff;"><?php echo htmlspecialchars($person['name']); ?></div>
                                        <div style="font-size: 0.85rem; color: var(--text-secondary);"><?php echo htmlspecialchars($person['user_email']); ?></div>
                                    </div>
                                </div>
                                <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 8px;">
                                    <div style="text-align: right;">
                                        <div style="font-size: 0.85rem; color: var(--text-muted);">Entered At</div>
                                        <div style="color: var(--text-secondary); font-weight: 500;"><?php echo date('h:i A', strtotime($person['timestamp'])); ?></div>
                                    </div>
                                    <form method="POST" action="admin_simulator.php" style="margin: 0;">
                                        <input type="hidden" name="email" value="<?php echo htmlspecialchars($person['user_email']); ?>">
                                        <button type="submit" name="action" value="exited" class="btn btn-outline" style="border-color: #ef4444; color: #ef4444; padding: 4px 10px; font-size: 0.8rem; border-radius: 4px; background: rgba(239, 68, 68, 0.1);">
                                            <i class="fa-solid fa-arrow-right-from-bracket"></i> Exit
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-bell-concierge"></i>
                        <p>No devotees currently in the temple.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

</body>
</html>
