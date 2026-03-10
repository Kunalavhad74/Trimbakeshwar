<?php
/*************************************************
 * Trimbakeshwar Darshan - Admin Dashboard
 * admin_dashboard.php
 *************************************************/

session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

/* ---------- CONFIG ---------- */
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'trimbakeshwar');

/* ---------- CONNECT MYSQL ---------- */
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Database Connection Error: " . $e->getMessage());
}

/* ---------- LOGOUT ---------- */
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];
$admin_role = $_SESSION['admin_role'];
$admin_name = $_SESSION['admin_name'];

/* ---------- DASHBOARD ACTIONS ---------- */

// TOKEN ACTIONS
if (isset($_POST['action'])) {
    $id = (int)$_POST['token_id'];
    $action = $_POST['action'];
    
    switch($action) {
        case 'call':
            $pdo->prepare("UPDATE darshan_tokens SET status='Called' WHERE id=?")->execute([$id]);
            break;
        case 'serve':
            $pdo->prepare("UPDATE darshan_tokens SET status='Served' WHERE id=?")->execute([$id]);
            break;
        case 'cancel':
            $pdo->prepare("UPDATE darshan_tokens SET status='Cancelled' WHERE id=?")->execute([$id]);
            break;
    }
}

// ADD NEW TOKEN
if (isset($_POST['add_token'])) {
    $name = trim($_POST['devotee_name']);
    $phone = trim($_POST['phone']);
    $slot_id = (int)$_POST['slot_id'];
    
    if (!empty($name) && $slot_id > 0) {
        // Get next token number for the slot
        $stmt = $pdo->prepare("SELECT MAX(token_no) as max_token FROM darshan_tokens WHERE slot_id = ?");
        $stmt->execute([$slot_id]);
        $result = $stmt->fetch();
        $next_token = ($result['max_token'] ?? 0) + 1;
        
        $pdo->prepare("INSERT INTO darshan_tokens (slot_id, name, phone, token_no, status) VALUES (?, ?, ?, ?, 'Pending')")
            ->execute([$slot_id, $name, $phone, $next_token]);
    }
}

/* ---------- FETCH DATA FOR DASHBOARD ---------- */

// Get dashboard statistics
$stats = $pdo->query("
    SELECT 
        (SELECT COUNT(*) FROM darshan_tokens WHERE DATE(issued_at) = CURDATE()) as today_tokens,
        (SELECT COUNT(*) FROM darshan_tokens WHERE status = 'Pending') as pending_tokens,
        (SELECT COUNT(*) FROM darshan_tokens WHERE status = 'Called') as called_tokens,
        (SELECT COUNT(*) FROM darshan_tokens WHERE status = 'Served') as served_tokens,
        (SELECT COUNT(*) FROM darshan_tokens) as total_tokens
")->fetch();

// Get recent tokens
$tokens = $pdo->query("
    SELECT t.*, s.name AS slot_name
    FROM darshan_tokens t
    LEFT JOIN darshan_slots s ON s.id = t.slot_id
    ORDER BY t.issued_at DESC
    LIMIT 50
")->fetchAll();

// Get active slots
$slots = $pdo->query("SELECT * FROM darshan_slots ORDER BY start_time")->fetchAll();

/* ---------- SIMULATOR LOGIC ---------- */
// Ensure table exists
$pdo->exec("CREATE TABLE IF NOT EXISTS devotee_entry_exit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    devotee_name VARCHAR(100) NOT NULL,
    rfid_tag VARCHAR(50) NOT NULL,
    entry_time DATETIME NOT NULL,
    exit_time DATETIME DEFAULT NULL,
    status ENUM('Inside', 'Exited') DEFAULT 'Inside'
)");

// Process Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['simulate_entry'])) {
        $name = trim($_POST['devotee_name']);
        if (empty($name)) {
            $name = "Devotee_" . rand(1000, 9999);
        }
        $rfid = "RFID_" . rand(10000, 99999);
        
        $stmt = $pdo->prepare("INSERT INTO devotee_entry_exit (devotee_name, rfid_tag, entry_time) VALUES (?, ?, NOW())");
        $stmt->execute([$name, $rfid]);
        
        header("Location: admin_dashboard.php?tab=simulator");
        exit;
    }
    
    if (isset($_POST['simulate_exit']) && isset($_POST['sim_id'])) {
        $sim_id = (int)$_POST['sim_id'];
        $stmt = $pdo->prepare("UPDATE devotee_entry_exit SET exit_time = NOW(), status = 'Exited' WHERE id = ?");
        $stmt->execute([$sim_id]);
        
        header("Location: admin_dashboard.php?tab=simulator");
        exit;
    }
    
    if (isset($_POST['clear_data'])) {
        $pdo->exec("TRUNCATE TABLE devotee_entry_exit");
        
        header("Location: admin_dashboard.php?tab=simulator");
        exit;
    }
}

// Fetch stats
$sim_stats = $pdo->query("
    SELECT 
        (SELECT COUNT(*) FROM devotee_entry_exit WHERE DATE(entry_time) = CURDATE()) as total_entered_today,
        (SELECT COUNT(*) FROM devotee_entry_exit WHERE status = 'Inside') as currently_inside,
        (SELECT COUNT(*) FROM devotee_entry_exit WHERE DATE(entry_time) = CURDATE() AND status = 'Exited') as total_exited_today
")->fetch();

// Fetch currently inside / missing devotees
$inside_devotees = $pdo->query("SELECT * FROM devotee_entry_exit WHERE status = 'Inside' ORDER BY entry_time DESC")->fetchAll();

// Fetch recent exits
$recent_exits = $pdo->query("SELECT * FROM devotee_entry_exit WHERE status = 'Exited' ORDER BY exit_time DESC LIMIT 50")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Trimbakeshwar Temple</title>
<style>
:root {
    --primary: #8b0000;
    --secondary: #b8860b;
    --light: #fff7e6;
    --dark: #333;
    --success: #28a745;
    --warning: #ffc107;
    --danger: #dc3545;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f8f9fa;
    color: #333;
}

/* Header */
.header {
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    color: white;
    padding: 1rem 2rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.header-content {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo-section {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.om-symbol {
    font-size: 2.5rem;
    font-weight: bold;
}

.site-title h1 {
    font-size: 1.5rem;
    font-weight: 600;
    line-height: 1.2;
}

.site-title .subtitle {
    font-size: 0.9rem;
    opacity: 0.9;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.welcome-msg {
    background: rgba(255,255,255,0.2);
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.9rem;
}

.logout-btn {
    background: rgba(255,255,255,0.2);
    color: white;
    border: 1px solid rgba(255,255,255,0.3);
    padding: 0.5rem 1.5rem;
    border-radius: 20px;
    cursor: pointer;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
}

.logout-btn:hover {
    background: rgba(255,255,255,0.3);
    transform: translateY(-2px);
}

/* Main Container */
.container {
    max-width: 1400px;
    margin: 2rem auto;
    padding: 0 1rem;
}

/* Dashboard Grid */
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

/* Cards */
.card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    padding: 1.5rem;
    transition: transform 0.3s, box-shadow 0.3s;
    border: 1px solid rgba(0,0,0,0.05);
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid var(--light);
}

.card-title {
    color: var(--primary);
    font-size: 1.25rem;
    font-weight: 600;
}

/* Stats Cards */
.stat-card {
    text-align: center;
    background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
}

.stat-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    opacity: 0.8;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: bold;
    color: var(--primary);
    margin: 0.5rem 0;
    line-height: 1;
}

.stat-label {
    color: #666;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 500;
}

/* Tables */
.table-responsive {
    overflow-x: auto;
    margin: 1rem 0;
    border-radius: 8px;
    background: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}

.table th {
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    color: white;
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    white-space: nowrap;
}

.table td {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #eee;
}

.table tbody tr:hover {
    background-color: #f9f9f9;
}

/* Status Badges */
.badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
}

.badge-pending {
    background: #fff3cd;
    color: #856404;
}

.badge-called {
    background: #d1ecf1;
    color: #0c5460;
}

.badge-served {
    background: #d4edda;
    color: #155724;
}

.badge-cancelled {
    background: #f8d7da;
    color: #721c24;
}

/* Buttons */
.btn {
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.9rem;
    font-weight: 600;
    transition: all 0.3s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-sm {
    padding: 0.25rem 0.75rem;
    font-size: 0.85rem;
}

.btn-primary {
    background: var(--primary);
    color: white;
}

.btn-primary:hover {
    background: #a00000;
    transform: translateY(-2px);
}

.btn-success {
    background: var(--success);
    color: white;
}

.btn-success:hover {
    background: #218838;
    transform: translateY(-2px);
}

.btn-warning {
    background: var(--warning);
    color: #212529;
}

.btn-warning:hover {
    background: #e0a800;
    transform: translateY(-2px);
}

.btn-danger {
    background: var(--danger);
    color: white;
}

.btn-danger:hover {
    background: #c82333;
    transform: translateY(-2px);
}

.btn-group {
    display: flex;
    gap: 0.5rem;
}

/* Forms */
.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: var(--dark);
    font-weight: 600;
    font-size: 0.9rem;
}

.form-control {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 1rem;
    transition: border 0.3s;
}

.form-control:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

/* Tabs */
.tabs {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 1.5rem;
    border-bottom: 2px solid #eee;
    padding-bottom: 0.5rem;
    flex-wrap: wrap;
}

.tab {
    padding: 0.75rem 1.5rem;
    background: #f8f9fa;
    border: none;
    border-radius: 6px 6px 0 0;
    cursor: pointer;
    font-weight: 600;
    color: #666;
    transition: all 0.3s;
    white-space: nowrap;
}

.tab:hover {
    background: #e9ecef;
}

.tab.active {
    background: var(--primary);
    color: white;
}

.tab-content {
    display: none;
    animation: fadeIn 0.3s;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.tab-content.active {
    display: block;
}

/* Footer */
.footer {
    text-align: center;
    padding: 2rem;
    color: #666;
    margin-top: 2rem;
    border-top: 1px solid #eee;
    font-size: 0.9rem;
}

/* Responsive */
@media (max-width: 768px) {
    .header-content {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .user-info {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .dashboard-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    }
    
    .tabs {
        justify-content: center;
    }
    
    .tab {
        flex: 1;
        min-width: 150px;
        text-align: center;
    }
    
    .table {
        font-size: 0.9rem;
    }
    
    .btn-group {
        flex-direction: column;
    }
}
</style>
</head>
<body>
<!-- Header -->
<header class="header">
    <div class="header-content">
        <div class="logo-section">
            <div class="om-symbol">ॐ</div>
            <div class="site-title">
                <h1>Trimbakeshwar Temple</h1>
                <div class="subtitle">Admin Dashboard</div>
            </div>
        </div>
        
       <div class="user-info">
    <div class="welcome-msg">
        Welcome, <?php echo htmlspecialchars($admin_name); ?> (<?php echo $admin_role; ?>)
    </div>

 <a href="toggle_live.php?set=ON" class="logout-btn">🟢 Live ON</a>
<a href="toggle_live.php?set=OFF" class="logout-btn">⚫ Live OFF</a>
<a href="live.php" target="_blank" class="logout-btn">🔴 Go Live</a>

    <a href="logout.php" class="logout-btn">Logout</a>
</div>

    </div>
</header>

<!-- Main Content -->
<main class="container">
    <!-- Dashboard Stats -->
    <div class="dashboard-grid">
        <div class="card stat-card">
            <div class="stat-icon">📊</div>
            <div class="stat-number"><?php echo $stats['today_tokens']; ?></div>
            <div class="stat-label">Today's Tokens</div>
        </div>
        
        <div class="card stat-card">
            <div class="stat-icon">⏳</div>
            <div class="stat-number"><?php echo $stats['pending_tokens']; ?></div>
            <div class="stat-label">Pending</div>
        </div>
        
        <div class="card stat-card">
            <div class="stat-icon">📢</div>
            <div class="stat-number"><?php echo $stats['called_tokens']; ?></div>
            <div class="stat-label">Called</div>
        </div>
        
        <div class="card stat-card">
            <div class="stat-icon">✅</div>
            <div class="stat-number"><?php echo $stats['served_tokens']; ?></div>
            <div class="stat-label">Served</div>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="tabs">
        <button class="tab active" onclick="switchTab('tokens')">Manage Tokens</button>
        <button class="tab" onclick="switchTab('issue-token')">Issue New Token</button>
        <button class="tab" onclick="switchTab('simulator')" style="background:var(--danger); color:white;">Devotee Simulator</button>
    </div>

    <!-- Tab 1: Manage Tokens -->
    <div id="tokens" class="tab-content active">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Recent Tokens</h2>
                <span>Total: <?php echo $stats['total_tokens']; ?></span>
            </div>
            
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Token #</th>
                            <th>Devotee Name</th>
                            <th>Phone</th>
                            <th>Slot</th>
                            <th>Status</th>
                            <th>Issued At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($tokens as $token): ?>
                        <tr>
                            <td><strong>#<?php echo $token['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($token['name']); ?></td>
                            <td><?php echo htmlspecialchars($token['phone']); ?></td>
                            <td><?php echo htmlspecialchars($token['slot_name']); ?></td>
                            <td>
                                <?php $statusClass = 'badge-' . strtolower($token['status']); ?>
                                <span class="badge <?php echo $statusClass; ?>">
                                    <?php echo $token['status']; ?>
                                </span>
                            </td>
                            <td><?php echo date('H:i', strtotime($token['issued_at'])); ?></td>
                            <td>
                                <div class="btn-group">
                                    <?php if ($token['status'] == 'Pending'): ?>
                                    <form method="post" style="display:inline">
                                        <input type="hidden" name="token_id" value="<?php echo $token['id']; ?>">
                                        <button type="submit" name="action" value="call" class="btn btn-warning btn-sm">Call</button>
                                    </form>
                                    <?php endif; ?>
                                    
                                    <?php if ($token['status'] == 'Called'): ?>
                                    <form method="post" style="display:inline">
                                        <input type="hidden" name="token_id" value="<?php echo $token['id']; ?>">
                                        <button type="submit" name="action" value="serve" class="btn btn-success btn-sm">Serve</button>
                                    </form>
                                    <?php endif; ?>
                                    
                                    <?php if ($token['status'] == 'Pending' || $token['status'] == 'Called'): ?>
                                    <form method="post" style="display:inline">
                                        <input type="hidden" name="token_id" value="<?php echo $token['id']; ?>">
                                        <button type="submit" name="action" value="cancel" class="btn btn-danger btn-sm" 
                                                onclick="return confirm('Cancel this token?')">Cancel</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tab 2: Issue New Token -->
    <div id="issue-token" class="tab-content">
        <div class="card">
            <h2 class="card-title">Issue New Darshan Token</h2>
            <form method="post">
                <div class="form-row">
                    <div class="form-group">
                        <label for="devotee_name">Devotee Name *</label>
                        <input type="text" class="form-control" id="devotee_name" name="devotee_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="slot_id">Darshan Slot *</label>
                        <select class="form-control" id="slot_id" name="slot_id" required>
                            <option value="">Select Slot</option>
                            <?php foreach($slots as $slot): ?>
                            <option value="<?php echo $slot['id']; ?>">
                                <?php echo htmlspecialchars($slot['name']); ?> 
                                (<?php echo $slot['start_time']; ?> - <?php echo $slot['end_time']; ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <button type="submit" name="add_token" class="btn btn-primary">
                    Issue Token
                </button>
            </form>
        </div>
    </div>

    <!-- Tab 3: Devotee Simulator -->
    <div id="simulator" class="tab-content">
        <div class="dashboard-grid">
            <div class="card stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-number"><?php echo $sim_stats['total_entered_today']; ?></div>
                <div class="stat-label">Total Entries Today</div>
            </div>
            <div class="card stat-card" style="border: 2px solid var(--danger);">
                <div class="stat-icon" style="color:var(--danger)">⚠️</div>
                <div class="stat-number" style="color:var(--danger)"><?php echo $sim_stats['currently_inside']; ?></div>
                <div class="stat-label">Currently Inside / Missing</div>
            </div>
            <div class="card stat-card">
                <div class="stat-icon">🚪</div>
                <div class="stat-number"><?php echo $sim_stats['total_exited_today']; ?></div>
                <div class="stat-label">Total Exits Today</div>
            </div>
        </div>

        <div class="card" style="margin-bottom: 2rem;">
            <h2 class="card-title">Simulate New Entry</h2>
            <form method="post" style="display:flex; align-items:center; gap: 1rem; flex-wrap: wrap;">
                <input type="text" name="devotee_name" class="form-control" placeholder="Enter Devotee Name (Optional)" style="max-width:300px;">
                <button type="submit" name="simulate_entry" class="btn btn-success">Simulate RFID Entry</button>
                <button type="submit" name="clear_data" class="btn btn-danger" onclick="return confirm('Clear all tracking data?');" style="margin-left:auto;">Reset All Data</button>
            </form>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">
            <!-- Missing/Inside Devotees -->
            <div class="card" style="border-top: 4px solid var(--danger);">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem; border-bottom:2px solid var(--light); padding-bottom: 0.75rem;">
                    <h2 style="color: var(--danger); font-size: 1.25rem;">Inside Temple / Missing</h2>
                </div>
                
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>RFID Tag</th>
                                <th>Entry Time</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($inside_devotees)): ?>
                            <tr><td colspan="4" style="text-align:center;">No devotees currently inside.</td></tr>
                            <?php else: ?>
                                <?php foreach($inside_devotees as $devotee): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($devotee['devotee_name']); ?></td>
                                    <td><?php echo htmlspecialchars($devotee['rfid_tag']); ?></td>
                                    <td><?php echo date('H:i:s', strtotime($devotee['entry_time'])); ?></td>
                                    <td>
                                        <form method="post" style="margin:0;">
                                            <input type="hidden" name="sim_id" value="<?php echo $devotee['id']; ?>">
                                            <button type="submit" name="simulate_exit" class="btn btn-primary btn-sm">Mark Exit</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Exits -->
            <div class="card" style="border-top: 4px solid var(--success);">
                <h2 class="card-title" style="color: var(--success);">Recent Exits</h2>
                
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>RFID Tag</th>
                                <th>Exit Time</th>
                                <th>Duration</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($recent_exits)): ?>
                            <tr><td colspan="4" style="text-align:center;">No recent exits.</td></tr>
                            <?php else: ?>
                                <?php foreach($recent_exits as $devotee): 
                                    $entry = strtotime($devotee['entry_time']);
                                    $exit = strtotime($devotee['exit_time']);
                                    $duration = round(abs($exit - $entry) / 60);
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($devotee['devotee_name']); ?></td>
                                    <td><?php echo htmlspecialchars($devotee['rfid_tag']); ?></td>
                                    <td><?php echo date('H:i:s', strtotime($devotee['exit_time'])); ?></td>
                                    <td><?php echo $duration; ?> mins</td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Footer -->
<footer class="footer">
    <p>© <?php echo date('Y'); ?> Shri Trimbakeshwar Jyotirling Temple, Nashik</p>
    <p>Admin Panel v1.0 | Last Refresh: <?php echo date('H:i:s'); ?></p>
</footer>

<script>
// Tab Switching Function
function switchTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.remove('active');
    });
    
    // Remove active class from all tabs
    document.querySelectorAll('.tab').forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Show selected tab content
    document.getElementById(tabName).classList.add('active');
    
    // Add active class to clicked tab
    document.querySelectorAll('.tab').forEach(tab => {
        if (tab.getAttribute('onclick') && tab.getAttribute('onclick').includes(tabName)) {
            tab.classList.add('active');
        }
    });
    
    // Store active tab in localStorage
    localStorage.setItem('activeTab', tabName);
}

// Restore active tab on page load
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const urlTab = urlParams.get('tab');
    if (urlTab) {
        localStorage.setItem('activeTab', urlTab);
        // Remove query string quietly
        window.history.replaceState(null, null, window.location.pathname);
    }
    const activeTab = urlTab || localStorage.getItem('activeTab') || 'tokens';
    
    if (document.getElementById(activeTab)) {
        document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
        
        // Find and activate the tab button
        document.querySelectorAll('.tab').forEach(tab => {
            if (tab.onclick && tab.onclick.toString().includes(activeTab)) {
                tab.classList.add('active');
            }
        });
        
        document.getElementById(activeTab).classList.add('active');
    }
    
    // Auto-refresh every 30 seconds
    setInterval(() => {
        if (!document.hidden) {
            window.location.reload();
        }
    }, 30000);
    
    // Add form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const required = this.querySelectorAll('[required]');
            let valid = true;
            
            required.forEach(input => {
                if (!input.value.trim()) {
                    valid = false;
                    input.style.borderColor = 'var(--danger)';
                } else {
                    input.style.borderColor = '';
                }
            });
            
            if (!valid) {
                e.preventDefault();
                alert('Please fill in all required fields!');
            }
        });
    });
});

// Redundant confirmation removed.
</script>
</body>
</html>