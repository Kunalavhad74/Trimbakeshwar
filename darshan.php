<?php
/*************************************************
 * Trimbakeshwar Temple - Devotee Dashboard
 * For: Darshan Tokens, Live Puja, Seva, Donation, Bhasma Aarti
 *************************************************/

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

/* ---------- FETCH ALL DATA ---------- */
try {
    // Get upcoming darshans
    $darshan_slots = $db->query(
        "SELECT * FROM darshan_slots ORDER BY start_time"
    )->fetchAll(PDO::FETCH_ASSOC);
    
    // Get latest tokens
    $recent_tokens = $db->query(
        "SELECT t.*, s.name as slot_name, s.start_time, s.end_time 
         FROM darshan_tokens t 
         JOIN darshan_slots s ON s.id = t.slot_id 
         ORDER BY t.issued_at DESC 
         LIMIT 5"
    )->fetchAll(PDO::FETCH_ASSOC);
    
    // Check if donation tables exist, if not use default
    try {
        // Get donation categories from database
        $donation_categories_db = $db->query("SELECT * FROM donation_categories WHERE is_active = 1 ORDER BY category_name")->fetchAll(PDO::FETCH_ASSOC);
        
        // Get donation stats
        $donation_stats = $db->query("
            SELECT 
                COUNT(*) as total_donations,
                SUM(CASE WHEN DATE(created_at) = CURDATE() THEN amount ELSE 0 END) as today_amount,
                SUM(amount) as total_amount
            FROM donations 
            WHERE payment_status = 'completed'
        ")->fetch(PDO::FETCH_ASSOC);
        
        // Get recent donations
        $recent_donations = $db->query("
            SELECT d.*, DATE_FORMAT(d.created_at, '%d %b %Y') as donation_date 
            FROM donations d 
            WHERE payment_status = 'completed'
            ORDER BY created_at DESC 
            LIMIT 5
        ")->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (PDOException $e) {
        // If tables don't exist, use defaults
        $donation_categories_db = [];
        $donation_stats = ['total_donations' => 0, 'today_amount' => 0, 'total_amount' => 0];
        $recent_donations = [];
    }
    
    // Temple timings (hardcoded for now)
    $temple_timings = [
        ['name' => 'Morning Darshan', 'time' => '5:00 AM - 12:00 PM'],
        ['name' => 'Maha Puja', 'time' => '12:00 PM - 1:00 PM'],
        ['name' => 'Afternoon Darshan', 'time' => '1:00 PM - 4:00 PM'],
        ['name' => 'Bhasma Aarti', 'time' => '4:00 PM - 5:00 PM'],
        ['name' => 'Evening Darshan', 'time' => '5:00 PM - 9:00 PM'],
        ['name' => 'Shayan Aarti', 'time' => '9:00 PM - 9:30 PM']
    ];
    
    // Seva types
    $seva_types = [
        ['name' => 'Rudrabhishek', 'amount' => 1100, 'duration' => '1 Hour'],
        ['name' => 'Laghu Rudra', 'amount' => 5100, 'duration' => '3 Hours'],
        ['name' => 'Maharudra', 'amount' => 11000, 'duration' => '1 Day'],
        ['name' => 'Ati Rudra', 'amount' => 51000, 'duration' => '3 Days'],
        ['name' => 'Sahasra Chandi', 'amount' => 25000, 'duration' => '1 Day'],
        ['name' => 'Ganpati Puja', 'amount' => 500, 'duration' => '30 Min'],
        ['name' => 'Maha Mrityunjaya', 'amount' => 750, 'duration' => '45 Min'],
        ['name' => 'Satyanarayan Puja', 'amount' => 1500, 'duration' => '2 Hours']
    ];
    
    // Default donation categories (if database table doesn't exist)
    $donation_categories = [
        ['name' => 'Temple Maintenance', 'icon' => '🛕'],
        ['name' => 'Annadanam (Food)', 'icon' => '🍚'],
        ['name' => 'Veda Pathashala', 'icon' => '📚'],
        ['name' => 'Medical Camp', 'icon' => '🏥'],
        ['name' => 'Cow Shelter', 'icon' => '🐄'],
        ['name' => 'Poor Devotee Help', 'icon' => '🙏']
    ];
    
    // Use database categories if available, otherwise use defaults
    $display_categories = !empty($donation_categories_db) ? $donation_categories_db : $donation_categories;
    
} catch (PDOException $e) {
    $error = "Error fetching data: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trimbakeshwar Temple - Devotee Dashboard</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@700;800&family=Tangerine:wght@700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gold: #DAA520;
            --deep-gold: #B8860B;
            --saffron: #FF8C00;
            --maroon: #800000;
            --holy-red: #8B0000;
            --light: #FFF8E1;
            --dark: #1a0a00;
            --success: #28a745;
            --warning: #ffc107;
            --info: #17a2b8;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1a0a00 0%, #2d1a0f 100%);
            color: var(--light);
            min-height: 100vh;
        }
        
        /* ---------- HEADER ---------- */
        .temple-header {
            background: linear-gradient(rgba(26, 10, 0, 0.95), rgba(26, 10, 0, 0.9)), 
                        url('https://images.unsplash.com/photo-1591369822096-ffd140ec948f?ixlib=rb-4.0.3') center/cover;
            padding: 20px 0;
            text-align: center;
            border-bottom: 3px solid var(--gold);
            box-shadow: 0 5px 30px rgba(218, 165, 32, 0.3);
        }
        
        .temple-header h1 {
            font-family: 'Tangerine', cursive;
            font-size: 4.5rem;
            color: var(--gold);
            text-shadow: 0 0 20px rgba(218, 165, 32, 0.8);
            margin-bottom: 10px;
        }
        
        .temple-header .tagline {
            font-size: 1.2rem;
            color: var(--light);
            letter-spacing: 3px;
            font-weight: 300;
        }
        
        /* ---------- NAVIGATION ---------- */
        .devotee-nav {
            background: rgba(139, 0, 0, 0.9);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.5);
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            padding: 0 20px;
        }
        
        .nav-btn {
            background: rgba(218, 165, 32, 0.9);
            color: var(--dark);
            border: none;
            padding: 12px 25px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .nav-btn:hover {
            background: var(--gold);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(218, 165, 32, 0.4);
        }
        
        .nav-btn.active {
            background: var(--saffron);
            color: white;
        }
        
        /* ---------- MAIN CONTAINER ---------- */
        .dashboard-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
        }
        
        /* ---------- SECTIONS ---------- */
        .section {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            border: 1px solid rgba(218, 165, 32, 0.2);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
        }
        
        .section:hover {
            transform: translateY(-5px);
            border-color: rgba(218, 165, 32, 0.4);
        }
        
        .section h2 {
            font-family: 'Playfair Display', serif;
            color: var(--gold);
            margin-bottom: 25px;
            font-size: 2.2rem;
            position: relative;
            padding-bottom: 15px;
        }
        
        .section h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, var(--gold), transparent);
        }
        
        /* ---------- DARSHAN SECTION ---------- */
        .darshan-slots {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .slot-card {
            background: rgba(139, 0, 0, 0.2);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            border: 2px solid rgba(218, 165, 32, 0.3);
            transition: all 0.3s ease;
        }
        
        .slot-card:hover {
            border-color: var(--gold);
            box-shadow: 0 10px 20px rgba(218, 165, 32, 0.2);
        }
        
        .slot-card h3 {
            color: var(--gold);
            margin-bottom: 15px;
            font-size: 1.5rem;
        }
        
        .slot-time {
            font-size: 1.8rem;
            color: var(--light);
            font-weight: 600;
            margin: 10px 0;
        }
        
        .book-btn {
            background: linear-gradient(135deg, var(--saffron), var(--gold));
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 15px;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .book-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(218, 165, 32, 0.4);
        }
        
        /* ---------- LIVE PUJA ---------- */
        .live-puja-container {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            margin-top: 20px;
        }
        
        .puja-video {
            width: 100%;
            height: 300px;
            background: linear-gradient(45deg, #000, #222);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: var(--gold);
        }
        
        .puja-info {
            background: rgba(0, 0, 0, 0.8);
            padding: 20px;
            border-top: 2px solid var(--gold);
        }
        
        /* ---------- SEVA CARDS ---------- */
        .seva-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .seva-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            padding: 20px;
            border: 1px solid rgba(218, 165, 32, 0.2);
        }
        
        .seva-name {
            color: var(--gold);
            font-size: 1.3rem;
            margin-bottom: 10px;
        }
        
        .seva-amount {
            font-size: 1.8rem;
            color: var(--light);
            font-weight: 600;
            margin: 10px 0;
        }
        
        /* ---------- DONATION ---------- */
        .donation-categories {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .donation-category {
            background: rgba(139, 0, 0, 0.2);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .donation-category:hover {
            background: rgba(139, 0, 0, 0.4);
            transform: translateY(-5px);
            text-decoration: none;
        }
        
        .category-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        /* ---------- SIDEBAR ---------- */
        .sidebar {
            position: sticky;
            top: 100px;
            height: fit-content;
        }
        
        .info-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            border: 1px solid rgba(218, 165, 32, 0.2);
        }
        
        .timing-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .timing-item:last-child {
            border-bottom: none;
        }
        
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        
        .stat-box {
            background: rgba(218, 165, 32, 0.1);
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            border: 1px solid rgba(218, 165, 32, 0.2);
        }
        
        .stat-number {
            font-size: 2rem;
            color: var(--gold);
            font-weight: 700;
        }
        
        /* ---------- MODAL ---------- */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background: linear-gradient(135deg, #1a0a00, #2d1a0f);
            width: 90%;
            max-width: 500px;
            border-radius: 20px;
            padding: 40px;
            border: 2px solid var(--gold);
            position: relative;
        }
        
        .close-modal {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 2rem;
            color: var(--gold);
            cursor: pointer;
        }
        
        .modal h3 {
            color: var(--gold);
            margin-bottom: 30px;
            text-align: center;
            font-size: 1.8rem;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            color: var(--gold);
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 15px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(218, 165, 32, 0.3);
            border-radius: 10px;
            color: white;
            font-size: 1rem;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--gold);
        }
        
        /* ---------- FOOTER ---------- */
        .temple-footer {
            background: rgba(26, 10, 0, 0.95);
            padding: 40px 0;
            text-align: center;
            border-top: 3px solid var(--gold);
            margin-top: 50px;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .contact-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 1024px) {
            .dashboard-container {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                position: static;
            }
            
            .nav-container {
                overflow-x: auto;
                justify-content: flex-start;
                padding-bottom: 10px;
            }
        }
        
        @media (max-width: 768px) {
            .temple-header h1 {
                font-size: 3.5rem;
            }
            
            .section {
                padding: 20px;
            }
            
            .darshan-slots,
            .seva-grid {
                grid-template-columns: 1fr;
            }
            
            .donation-categories {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        /* Add this to your existing CSS */
.nav-container a.nav-btn {
    background: rgba(218, 165, 32, 0.9);
    color: var(--dark);
    border: none;
    padding: 12px 25px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    text-decoration: none;
}

.nav-container a.nav-btn:hover {
    background: var(--gold);
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(218, 165, 32, 0.4);
}

.nav-container a.nav-btn.active {
    background: var(--saffron);
    color: white;
}
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .section {
            animation: fadeIn 0.6s ease;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #1a0a00;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--gold);
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header class="temple-header">
        <h1>श्री त्र्यंबकेश्वर ज्योतिर्लिंग</h1>
        <div class="tagline">Nashik, Maharashtra | One of the 12 Jyotirlingas</div>
    </header>
    
    <!-- NAVIGATION -->
    <nav class="devotee-nav">
        <div class="nav-container">
            <!-- Darshan Tokens - Changed to link -->
        <a href="darshan_booking.php" class="nav-btn active" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fas fa-hands-praying"></i> Darshan Tokens
        </a>
            <button class="nav-btn" onclick="showSection('puja')">
                <i class="fas fa-fire"></i> Live Puja
            </button>
         <a href="seva_booking.php" class="nav-btn" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
    <i class="fas fa-gem"></i> Book Seva
</a>
            <button class="nav-btn" onclick="showSection('donation')">
                <i class="fas fa-donate"></i> Donation
            </button>
            <button class="nav-btn" onclick="showSection('bhasma')">
                <i class="fas fa-smog"></i> Bhasma Aarti
            </button>
            <button class="nav-btn" onclick="showSection('info')">
                <i class="fas fa-info-circle"></i> Temple Info
            </button>
             <a href="logout.php" class="nav-btn" style="background:#b30000;color:white;">
    <i class="fas fa-sign-out-alt"></i> Logout
</a>
        </div>
    </nav>
    
    <!-- MAIN DASHBOARD -->
    <div class="dashboard-container">
        <!-- MAIN CONTENT -->
        <div class="main-content">
            <!-- DARSHAN BOOKING SECTION -->
            <section id="darshan" class="section">
                <h2><i class="fas fa-ticket-alt"></i> Book Darshan Token</h2>
                <p>Secure your darshan slot to avoid long queues. Choose from available time slots below.</p>
                
                <?php if(isset($error)): ?>
                    <div style="background: rgba(255,0,0,0.1); color: #ff6b6b; padding: 15px; border-radius: 10px; margin: 20px 0;">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <!-- QUICK STATS BAR -->
                <div style="display: flex; justify-content: space-between; background: rgba(139,0,0,0.2); padding: 15px; border-radius: 10px; margin: 20px 0; flex-wrap: wrap; gap: 10px;">
                    <div style="text-align: center; flex: 1; min-width: 150px;">
                        <div style="font-size: 1.8rem; color: var(--gold); font-weight: 700;">
                            <?php echo isset($darshan_slots) ? count($darshan_slots) : 0; ?>
                        </div>
                        <div style="font-size: 0.9rem;">Available Slots</div>
                    </div>
                    <div style="text-align: center; flex: 1; min-width: 150px;">
                        <div style="font-size: 1.8rem; color: var(--gold); font-weight: 700;">
                            <?php echo isset($recent_tokens) ? count($recent_tokens) : 0; ?>
                        </div>
                        <div style="font-size: 0.9rem;">Today's Tokens</div>
                    </div>
                    <div style="text-align: center; flex: 1; min-width: 150px;">
                        <div style="font-size: 1.8rem; color: var(--gold); font-weight: 700;">
                            <?php 
                            $avg_wait = 20; // Average wait time in minutes
                            echo $avg_wait . " min";
                            ?>
                        </div>
                        <div style="font-size: 0.9rem;">Avg. Wait Time</div>
                    </div>
                    <div style="text-align: center; flex: 1; min-width: 150px;">
                        <div style="font-size: 1.8rem; color: var(--gold); font-weight: 700;">
                            Free
                        </div>
                        <div style="font-size: 0.9rem;">Entry Fee</div>
                    </div>
                </div>
                
                <!-- DARSHAN SLOTS GRID -->
                <div class="darshan-slots">
                    <?php if(isset($darshan_slots) && !empty($darshan_slots)): ?>
                        <?php foreach($darshan_slots as $slot): ?>
                            <div class="slot-card">
                                <h3><?php echo htmlspecialchars($slot['name']); ?></h3>
                                <div class="slot-time">
                                    <?php 
                                    $start = date("g:i A", strtotime($slot['start_time']));
                                    $end = date("g:i A", strtotime($slot['end_time']));
                                    echo $start . " - " . $end;
                                    ?>
                                </div>
                                <div style="color: rgba(255,255,255,0.7); margin: 10px 0;">
                                    <i class="fas fa-users"></i> 
                                    Capacity: <?php echo $slot['capacity'] ?? 50; ?> persons/slot
                                </div>
                                <div style="color: var(--success); font-weight: 500; margin: 10px 0;">
                                    <i class="fas fa-check-circle"></i> 
                                    Available: <span id="count-<?php echo $slot['id']; ?>"><?php echo $slot['available_slots'] ?? 15; ?></span> slots
                                </div>
                                <button class="book-btn" onclick="bookDarshan(<?php echo $slot['id']; ?>)">
                                    <i class="fas fa-calendar-plus"></i> Book Token
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- DEFAULT SLOTS IF DATABASE HAS NO DATA -->
                        <?php 
                        $default_slots = [
                            ['id' => 1, 'name' => 'Morning Special', 'time' => '5:00 AM - 7:00 AM'],
                            ['id' => 2, 'name' => 'General Darshan', 'time' => '7:00 AM - 12:00 PM'],
                            ['id' => 3, 'name' => 'Afternoon Slot', 'time' => '1:00 PM - 4:00 PM'],
                            ['id' => 4, 'name' => 'Evening Darshan', 'time' => '5:00 PM - 7:00 PM'],
                            ['id' => 5, 'name' => 'Night Darshan', 'time' => '7:00 PM - 9:00 PM'],
                            ['id' => 6, 'name' => 'Special Puja Slot', 'time' => '12:00 PM - 1:00 PM'],
                        ];
                        ?>
                        <?php foreach($default_slots as $slot): ?>
                            <div class="slot-card">
                                <h3><?php echo $slot['name']; ?></h3>
                                <div class="slot-time"><?php echo $slot['time']; ?></div>
                                <div style="color: rgba(255,255,255,0.7); margin: 10px 0;">
                                    <i class="fas fa-users"></i> Capacity: 50 persons/slot
                                </div>
                                <div style="color: var(--success); font-weight: 500; margin: 10px 0;">
                                    <i class="fas fa-check-circle"></i> 
                                    Available: <span id="count-<?php echo $slot['id']; ?>"><?php echo rand(5, 25); ?></span> slots
                                </div>
                                <button class="book-btn" onclick="bookDarshan(<?php echo $slot['id']; ?>)">
                                    <i class="fas fa-calendar-plus"></i> Book Token
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <!-- RECENT TOKENS -->
                <?php if(isset($recent_tokens) && !empty($recent_tokens)): ?>
                <div style="margin-top: 40px; background: rgba(0,100,0,0.1); padding: 25px; border-radius: 15px;">
                    <h4 style="color: var(--success); margin-bottom: 20px;">
                        <i class="fas fa-history"></i> Recently Issued Tokens
                    </h4>
                    <div style="display: grid; gap: 12px;">
                        <?php foreach($recent_tokens as $token): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; 
                                   padding: 15px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                            <div>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="font-size: 1.8rem; color: var(--gold); font-weight: 700;">
                                        #<?php echo str_pad($token['id'] ?? rand(1000, 9999), 4, '0', STR_PAD_LEFT); ?>
                                    </div>
                                    <div>
                                        <div style="font-weight: 500;"><?php echo htmlspecialchars($token['devotee_name'] ?? 'Devotee'); ?></div>
                                        <div style="font-size: 0.85rem; color: rgba(255,255,255,0.6);">
                                            <?php echo $token['slot_name'] ?? 'General Darshan'; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <div style="color: var(--gold); font-weight: 600;">
                                    <?php 
                                    $time = $token['start_time'] ?? '10:00:00';
                                    echo date("g:i A", strtotime($time));
                                    ?>
                                </div>
                                <div style="font-size: 0.8rem; color: rgba(255,255,255,0.6);">
                                    <?php 
                                    $issued = $token['issued_at'] ?? date('Y-m-d H:i:s');
                                    echo date("d M, g:i A", strtotime($issued));
                                    ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- IMPORTANT GUIDELINES -->
                <div style="margin-top: 30px; background: rgba(139,0,0,0.1); padding: 20px; border-radius: 10px;">
                    <h4 style="color: var(--gold); margin-bottom: 15px;">
                        <i class="fas fa-info-circle"></i> Important Guidelines
                    </h4>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                        <div>
                            <h5 style="color: var(--saffron); margin-bottom: 10px;">Before Darshan:</h5>
                            <ul style="list-style: none; padding-left: 0;">
                                <li style="padding: 5px 0;">
                                    <i class="fas fa-check" style="color: var(--success); margin-right: 10px;"></i>
                                    Arrive 30 minutes before your slot
                                </li>
                                <li style="padding: 5px 0;">
                                    <i class="fas fa-check" style="color: var(--success); margin-right: 10px;"></i>
                                    Carry valid ID proof
                                </li>
                                <li style="padding: 5px 0;">
                                    <i class="fas fa-check" style="color: var(--success); margin-right: 10px;"></i>
                                    Mobile token accepted
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h5 style="color: var(--saffron); margin-bottom: 10px;">Dress Code:</h5>
                            <ul style="list-style: none; padding-left: 0;">
                                <li style="padding: 5px 0;">
                                    <i class="fas fa-check" style="color: var(--success); margin-right: 10px;"></i>
                                    Traditional attire preferred
                                </li>
                                <li style="padding: 5px 0;">
                                    <i class="fas fa-check" style="color: var(--success); margin-right: 10px;"></i>
                                    Avoid shorts & sleeveless
                                </li>
                                <li style="padding: 5px 0;">
                                    <i class="fas fa-check" style="color: var(--success); margin-right: 10px;"></i>
                                    Footwear not allowed
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- QUICK ACTIONS -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 30px;">
                    <button class="book-btn" style="background: linear-gradient(135deg, var(--info), #17a2b8);"
                            onclick="showSection('puja')">
                        <i class="fas fa-video"></i> Watch Live Darshan
                    </button>
                    <button class="book-btn" style="background: linear-gradient(135deg, var(--success), #28a745);"
                            onclick="window.location.href='my_bookings.php'">
                        <i class="fas fa-list-alt"></i> View My Bookings
                    </button>
                    <button class="book-btn" style="background: linear-gradient(135deg, #6f42c1, #6610f2);"
                            onclick="window.print()">
                        <i class="fas fa-print"></i> Print Token
                    </button>
                </div>
            </section>
            
            <!-- LIVE PUJA SECTION -->
            <section id="puja" class="section" style="display: none;">
                <h2><i class="fas fa-video"></i> Live Puja Streaming</h2>
                <p>Watch live puja from the sanctum sanctorum. Experience divine vibrations.</p>
                
                <div class="live-puja-container">
                    <div class="puja-video">
                        <i class="fas fa-play-circle"></i>
                        <div style="text-align: center;">
                            <div style="font-size: 1.5rem; margin-bottom: 10px;">Live Streaming Will Start Soon</div>
                            <div style="font-size: 1rem;">Next Live: Maha Rudrabhishek at 12:00 PM</div>
                        </div>
                    </div>
                    <div class="puja-info">
                        <h4 style="color: var(--gold); margin-bottom: 15px;">Today's Puja Schedule</h4>
                        <div style="display: grid; gap: 10px;">
                            <div style="display: flex; justify-content: space-between;">
                                <span>Kakad Aarti</span>
                                <span>5:00 AM</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span>Mahapuja</span>
                                <span>12:00 PM</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span>Bhasma Aarti</span>
                                <span>4:00 PM</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span>Shayan Aarti</span>
                                <span>9:00 PM</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div style="margin-top: 30px; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                    <button class="book-btn" onclick="requestLivePuja('Rudrabhishek')">
                        <i class="fas fa-calendar-alt"></i> Request Special Puja
                    </button>
                    <button class="book-btn" style="background: linear-gradient(135deg, var(--maroon), var(--saffron));">
                        <i class="fas fa-bell"></i> Set Puja Reminder
                    </button>
                </div>
            </section>
            
           <!-- In the Seva Booking Section -->
<div class="seva-grid">
    <?php foreach($seva_types as $seva): ?>
    <div class="seva-card">
        <h3 class="seva-name"><?php echo $seva['name']; ?></h3>
        <div class="seva-amount">₹ <?php echo number_format($seva['amount']); ?></div>
        <div style="color: rgba(255,255,255,0.7); margin: 10px 0;">
            <i class="fas fa-clock"></i> Duration: <?php echo $seva['duration']; ?>
        </div>
        <!-- Change button to link -->
        <a href="seva_booking_form.php?seva=<?php echo urlencode($seva['name']); ?>&amount=<?php echo $seva['amount']; ?>&duration=<?php echo urlencode($seva['duration']); ?>" 
           class="book-btn" style="display: block; text-decoration: none; text-align: center;">
            <i class="fas fa-calendar-check"></i> Book Now
        </a>
    </div>
    <?php endforeach; ?>
</div>
            
            <!-- DONATION SECTION -->
            <section id="donation" class="section" style="display: none;">
                <h2><i class="fas fa-heart"></i> Make a Donation</h2>
                <p>Support temple activities and help the needy. Every contribution matters.</p>
                
                <div class="donation-categories">
                    <?php foreach($display_categories as $category): 
                        $category_name = isset($category['category_name']) ? $category['category_name'] : $category['name'];
                        $category_icon = isset($category['icon']) ? $category['icon'] : '💰';
                        $min_amount = isset($category['min_amount']) ? $category['min_amount'] : 101;
                    ?>
                    <a href="donation_form.php?category=<?php echo urlencode($category_name); ?>" class="donation-category">
                        <div class="category-icon"><?php echo htmlspecialchars($category_icon); ?></div>
                        <div style="font-weight: 500;"><?php echo htmlspecialchars($category_name); ?></div>
                        <?php if($min_amount > 101): ?>
                        <div style="font-size: 0.8rem; color: rgba(255,255,255,0.6); margin-top: 5px;">
                            Min: ₹<?php echo number_format($min_amount); ?>
                        </div>
                        <?php endif; ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                
                <div style="margin-top: 30px;">
                    <h4 style="color: var(--gold); margin-bottom: 15px;">Quick Donation Amounts</h4>
                    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                        <?php 
                        $amounts = [101, 501, 1100, 2100, 5100, 11000, 21000, 51000];
                        foreach($amounts as $amount): 
                        ?>
                        <a href="donation_form.php?amount=<?php echo $amount; ?>&category=Temple+Maintenance">
                            <button style="background: rgba(218,165,32,0.2); border: 1px solid rgba(218,165,32,0.3); 
                                           color: white; padding: 12px 25px; border-radius: 10px; 
                                           font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                                ₹ <?php echo number_format($amount); ?>
                            </button>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- CUSTOM DONATION FORM -->
                <div style="margin-top: 30px; padding: 25px; background: rgba(139,0,0,0.1); border-radius: 15px;">
                    <h4 style="color: var(--gold); margin-bottom: 20px;">Custom Donation Amount</h4>
                    <form method="GET" action="donation_form.php" style="display: flex; gap: 15px; align-items: flex-end;">
                        <div style="flex: 1;">
                            <label style="color: var(--gold); margin-bottom: 8px; display: block;">Select Category</label>
                            <select name="category" class="form-control" required>
                                <option value="">Select Category</option>
                                <?php foreach($display_categories as $category): 
                                    $cat_name = isset($category['category_name']) ? $category['category_name'] : $category['name'];
                                ?>
                                <option value="<?php echo htmlspecialchars($cat_name); ?>">
                                    <?php echo htmlspecialchars($cat_name); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div style="flex: 1;">
                            <label style="color: var(--gold); margin-bottom: 8px; display: block;">Enter Amount (₹)</label>
                            <input type="number" name="amount" class="form-control" min="101" required 
                                   placeholder="Minimum ₹101">
                        </div>
                        <button type="submit" class="book-btn" style="flex: 0.5;">
                            <i class="fas fa-arrow-right"></i> Continue
                        </button>
                    </form>
                </div>
                
                <!-- RECENT DONATIONS -->
                <?php if(!empty($recent_donations)): ?>
                <div style="margin-top: 30px; background: rgba(0,100,0,0.1); padding: 20px; border-radius: 10px;">
                    <h4 style="color: var(--success); margin-bottom: 15px;">
                        <i class="fas fa-history"></i> Recent Donations
                    </h4>
                    <div style="display: grid; gap: 10px;">
                        <?php foreach($recent_donations as $donation): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; 
                                   padding: 12px; background: rgba(255,255,255,0.05); border-radius: 8px;">
                            <div>
                                <div style="font-weight: 500;"><?php echo htmlspecialchars(substr($donation['donor_name'], 0, 15)); ?></div>
                                <div style="font-size: 0.85rem; color: rgba(255,255,255,0.6);">
                                    <?php echo htmlspecialchars($donation['category']); ?>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <div style="color: var(--gold); font-weight: 600;">
                                    ₹ <?php echo number_format($donation['amount']); ?>
                                </div>
                                <div style="font-size: 0.8rem; color: rgba(255,255,255,0.6);">
                                    <?php echo $donation['donation_date']; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- DONATION IMPACT -->
                <div style="margin-top: 30px; background: rgba(0,100,0,0.1); padding: 20px; border-radius: 10px;">
                    <h4 style="color: var(--success); margin-bottom: 10px;">
                        <i class="fas fa-leaf"></i> Donation Impact
                    </h4>
                    <p style="color: rgba(255,255,255,0.8);">
                        Your donation helps in temple maintenance, free food distribution (Annadanam), 
                        education of Vedic scholars, and medical camps for pilgrims.
                    </p>
                    
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-top: 20px;">
                        <div style="text-align: center; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                            <div style="font-size: 1.8rem; color: var(--gold); font-weight: 600;">
                                <?php echo number_format($donation_stats['total_donations']); ?>
                            </div>
                            <div style="font-size: 0.9rem;">Total Donations</div>
                        </div>
                        <div style="text-align: center; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                            <div style="font-size: 1.8rem; color: var(--gold); font-weight: 600;">
                                ₹ <?php echo number_format($donation_stats['today_amount']); ?>
                            </div>
                            <div style="font-size: 0.9rem;">Today's Donations</div>
                        </div>
                        <div style="text-align: center; padding: 15px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                            <div style="font-size: 1.8rem; color: var(--gold); font-weight: 600;">
                                ₹ <?php echo number_format($donation_stats['total_amount']); ?>
                            </div>
                            <div style="font-size: 0.9rem;">Total Amount</div>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- BHASMA AARTI SECTION -->
            <section id="bhasma" class="section" style="display: none;">
                <h2><i class="fas fa-smog"></i> Bhasma Aarti</h2>
                <p>Experience the divine Bhasma Aarti - A unique ritual of Lord Shiva.</p>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 20px;">
                    <div style="background: rgba(139,0,0,0.1); padding: 25px; border-radius: 15px;">
                        <h4 style="color: var(--gold); margin-bottom: 15px;">Timings</h4>
                        <div style="font-size: 2.5rem; color: var(--light); font-weight: 700; text-align: center;">
                            4:00 PM
                        </div>
                        <p style="text-align: center; margin-top: 10px;">Daily Evening</p>
                        
                        <div style="margin-top: 20px;">
                            <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.1);">
                                <span>Duration:</span>
                                <span>45 Minutes</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.1);">
                                <span>Special Days:</span>
                                <span>Monday & Pradosham</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; padding: 10px 0;">
                                <span>VIP Pass:</span>
                                <span>₹ 500 per person</span>
                            </div>
                        </div>
                    </div>
                    
                    <div style="background: rgba(0,0,0,0.3); padding: 25px; border-radius: 15px;">
                        <h4 style="color: var(--gold); margin-bottom: 15px;">About Bhasma Aarti</h4>
                        <p style="line-height: 1.6; color: rgba(255,255,255,0.9);">
                            Bhasma Aarti is performed with sacred ash (Vibhuti) which represents 
                            the ephemeral nature of life. It is one of the most powerful rituals 
                            at Trimbakeshwar, believed to wash away sins and grant liberation.
                        </p>
                        
                        <div style="margin-top: 20px;">
                            <h5 style="color: var(--saffron); margin-bottom: 10px;">Guidelines:</h5>
                            <ul style="list-style: none; padding-left: 0;">
                                <li style="padding: 5px 0;">
                                    <i class="fas fa-check" style="color: var(--success); margin-right: 10px;"></i>
                                    Strict dress code: Traditional wear only
                                </li>
                                <li style="padding: 5px 0;">
                                    <i class="fas fa-check" style="color: var(--success); margin-right: 10px;"></i>
                                    Photography not allowed
                                </li>
                                <li style="padding: 5px 0;">
                                    <i class="fas fa-check" style="color: var(--success); margin-right: 10px;"></i>
                                    Arrive 30 minutes before
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <button class="book-btn" style="margin-top: 30px; background: linear-gradient(135deg, #333, #666);"
                        onclick="bookBhasmaPass()">
                    <i class="fas fa-crown"></i> Book VIP Pass for Bhasma Aarti
                </button>
            </section>
           
            <!-- TEMPLE INFO SECTION -->
            <section id="info" class="section" style="display: none;">
            
                <h2><i class="fas fa-landmark"></i> About Trimbakeshwar</h2>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 20px;">
                    <div>
                        <h4 style="color: var(--gold); margin-bottom: 15px;">Significance</h4>
                        <p style="line-height: 1.6; color: rgba(255,255,255,0.9);">
                            Trimbakeshwar Temple is one of the twelve Jyotirlingas, housing 
                            a unique Linga with three faces representing Brahma, Vishnu, and Shiva. 
                            It is the source of the holy Godavari River.
                        </p>
                        
                        <div style="margin-top: 20px;">
                            <h5 style="color: var(--saffron); margin-bottom: 10px;">Key Features:</h5>
                            <ul style="list-style: none; padding-left: 0;">
                                <li style="padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.1);">
                                    <i class="fas fa-star" style="color: var(--gold); margin-right: 10px;"></i>
                                    One of 12 Jyotirlingas
                                </li>
                                <li style="padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.1);">
                                    <i class="fas fa-water" style="color: var(--info); margin-right: 10px;"></i>
                                    Source of Godavari River
                                </li>
                                <li style="padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.1);">
                                    <i class="fas fa-mountain" style="color: green; margin-right: 10px;"></i>
                                    Located in Brahmagiri Hills
                                </li>
                                <li style="padding: 8px 0;">
                                    <i class="fas fa-history" style="color: var(--warning); margin-right: 10px;"></i>
                                    Built in 18th Century
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <div>
                        <h4 style="color: var(--gold); margin-bottom: 15px;">How to Reach</h4>
                        <div style="background: rgba(139,0,0,0.1); padding: 20px; border-radius: 10px;">
                            <div style="margin-bottom: 15px;">
                                <strong style="color: var(--gold);">By Air:</strong>
                                <div>Nearest airport: Nashik (40 km)</div>
                            </div>
                            <div style="margin-bottom: 15px;">
                                <strong style="color: var(--gold);">By Train:</strong>
                                <div>Nearest station: Nashik Road (30 km)</div>
                            </div>
                            <div>
                                <strong style="color: var(--gold);">By Road:</strong>
                                <div>Well connected from Mumbai, Pune, Nashik</div>
                            </div>
                        </div>
                        
                        <div style="margin-top: 20px;">
                            <h5 style="color: var(--saffron); margin-bottom: 10px;">Contact:</h5>
                            <div style="display: flex; align-items: center; margin-bottom: 10px;">
                                <i class="fas fa-phone" style="color: var(--gold); margin-right: 10px;"></i>
                                <span>+91-253-XXXXXXX</span>
                            </div>
                            <div style="display: flex; align-items: center;">
                                <i class="fas fa-envelope" style="color: var(--gold); margin-right: 10px;"></i>
                                <span>info@trimbakeshwar.org</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        
        <!-- SIDEBAR -->
        <div class="sidebar">
            <!-- TEMPLE TIMINGS -->
            <div class="info-card">
                <h3><i class="fas fa-clock"></i> Temple Timings</h3>
                <div style="margin-top: 15px;">
                    <?php foreach($temple_timings as $timing): ?>
                    <div class="timing-item">
                        <span><?php echo $timing['name']; ?></span>
                        <span style="color: var(--gold); font-weight: 500;"><?php echo $timing['time']; ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- QUICK STATS -->
            <div class="info-card">
                <h3><i class="fas fa-chart-line"></i> Today's Stats</h3>
                <div class="quick-stats">
                    <div class="stat-box">
                        <div class="stat-number"><?php echo count($recent_tokens); ?></div>
                        <div>Tokens Issued</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">4</div>
                        <div>Live Pujas</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">12</div>
                        <div>Sevas Booked</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-number">₹ <span id="todayDonations">
                            <?php 
                            $today_amount = isset($donation_stats['today_amount']) ? $donation_stats['today_amount'] : 85000;
                            if($today_amount >= 1000) {
                                echo number_format($today_amount/1000, 0) . 'K';
                            } else {
                                echo number_format($today_amount);
                            }
                            ?>
                        </span></div>
                        <div>Donations</div>
                    </div>
                </div>
            </div>
            
            <!-- TOP DONORS -->
            <?php if(!empty($recent_donations)): ?>
            <div class="info-card">
                <h3><i class="fas fa-medal"></i> Top Donors Today</h3>
                <div style="margin-top: 15px; max-height: 200px; overflow-y: auto;">
                    <?php 
                    $top_donors = array_slice($recent_donations, 0, 4);
                    foreach($top_donors as $donation): 
                    ?>
                    <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.1);">
                        <span><?php echo htmlspecialchars(substr($donation['donor_name'], 0, 10)); ?>...</span>
                        <span style="color: var(--gold);">₹ <?php echo number_format($donation['amount']); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- WEATHER -->
            <div class="info-card">
                <h3><i class="fas fa-cloud-sun"></i> Weather</h3>
                <div style="display: flex; align-items: center; margin-top: 15px;">
                    <div style="font-size: 3rem; margin-right: 15px;">⛅</div>
                    <div>
                        <div style="font-size: 1.8rem; font-weight: 600;">28°C</div>
                        <div style="color: rgba(255,255,255,0.7);">Pleasant • Nashik</div>
                    </div>
                </div>
            </div>
            
            <!-- QUICK LINKS -->
            <div class="info-card">
                <h3><i class="fas fa-link"></i> Quick Links</h3>
                <div style="margin-top: 15px; display: grid; gap: 10px;">
                    <a href="#" style="color: var(--gold); text-decoration: none; padding: 10px; background: rgba(218,165,32,0.1); border-radius: 8px;">
                        <i class="fas fa-calendar"></i> Festival Calendar
                    </a>
                    <a href="#" style="color: var(--gold); text-decoration: none; padding: 10px; background: rgba(218,165,32,0.1); border-radius: 8px;">
                        <i class="fas fa-map-marked-alt"></i> Temple Map
                    </a>
                    <a href="#" style="color: var(--gold); text-decoration: none; padding: 10px; background: rgba(218,165,32,0.1); border-radius: 8px;">
                        <i class="fas fa-hotel"></i> Accommodation
                    </a>
                    <a href="#" style="color: var(--gold); text-decoration: none; padding: 10px; background: rgba(218,165,32,0.1); border-radius: 8px;">
                        <i class="fas fa-question-circle"></i> FAQs
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- FOOTER -->
    <footer class="temple-footer">
        <div class="footer-content">
            <div class="contact-info">
                <div>
                    <h4 style="color: var(--gold); margin-bottom: 15px;">Contact Us</h4>
                    <p><i class="fas fa-map-marker-alt"></i> Trimbak, Nashik, Maharashtra 422212</p>
                    <p><i class="fas fa-phone"></i> +91-253-XXXXXXX</p>
                    <p><i class="fas fa-envelope"></i> info@trimbakeshwar.org</p>
                </div>
                <div>
                    <h4 style="color: var(--gold); margin-bottom: 15px;">Social Media</h4>
                    <div style="display: flex; gap: 15px; font-size: 1.5rem;">
                        <a href="#" style="color: var(--gold);"><i class="fab fa-facebook"></i></a>
                        <a href="#" style="color: var(--gold);"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="color: var(--gold);"><i class="fab fa-youtube"></i></a>
                        <a href="#" style="color: var(--gold);"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
                <p>© 2024 Shri Trimbakeshwar Temple Trust. All rights reserved.</p>
                <p style="color: rgba(255,255,255,0.7); font-size: 0.9rem; margin-top: 10px;">
                    ॐ नमः शिवाय | May Lord Shiva bless you with happiness and prosperity
                </p>
            </div>
        </div>
    </footer>
    
    <!-- MODAL FOR BOOKING -->
    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <h3 id="modalTitle">Book Darshan Token</h3>
            <form id="bookingForm" onsubmit="submitBooking(event)">
                <div class="form-group">
                    <label for="devoteeName">Your Name *</label>
                    <input type="text" id="devoteeName" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="devoteePhone">Phone Number *</label>
                    <input type="tel" id="devoteePhone" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="devoteeEmail">Email Address</label>
                    <input type="email" id="devoteeEmail" class="form-control">
                </div>
                <div class="form-group">
                    <label for="devoteeCount">Number of Persons *</label>
                    <select id="devoteeCount" class="form-control" required>
                        <option value="1">1 Person</option>
                        <option value="2">2 Persons</option>
                        <option value="3">3 Persons</option>
                        <option value="4">4 Persons</option>
                        <option value="5">5 Persons</option>
                        <option value="6">6+ Persons</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="specialRequest">Special Requests</label>
                    <textarea id="specialRequest" class="form-control" rows="3" placeholder="Any special requirements or prayers..."></textarea>
                </div>
                <button type="submit" class="book-btn" style="margin-top: 20px;">
                    <i class="fas fa-check-circle"></i> Confirm Booking
                </button>
            </form>
        </div>
    </div>
    
    <script>
        // Navigation functionality
        function showSection(sectionId) {
            // Hide all sections
            document.querySelectorAll('.section').forEach(section => {
                section.style.display = 'none';
            });
            
            // Remove active class from all buttons
            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected section
            document.getElementById(sectionId).style.display = 'block';
            
            // Add active class to clicked button
            event.target.classList.add('active');
        }
        
        // Modal functions
        let currentBookingType = '';
        
        function bookDarshan(slotId) {
            currentBookingType = 'darshan';
            document.getElementById('modalTitle').textContent = 'Book Darshan Token';
            document.getElementById('bookingModal').style.display = 'flex';
        }
        
        function bookSeva(sevaName, amount) {
            currentBookingType = 'seva';
            document.getElementById('modalTitle').textContent = 'Book ' + sevaName + ' Seva (₹' + amount.toLocaleString() + ')';
            document.getElementById('bookingModal').style.display = 'flex';
        }
        
        function quickDonate(amount) {
            if (confirm('Would you like to donate ₹' + amount.toLocaleString() + ' to Temple Maintenance?')) {
                // Redirect to donation form with amount pre-filled
                window.location.href = 'donation_form.php?amount=' + amount + '&category=Temple+Maintenance';
            }
        }
        
        function bookBhasmaPass() {
            if (confirm('Book VIP Pass for Bhasma Aarti?\n\nCost: ₹500 per person\nIncludes: Front row seating, Prasad')) {
                currentBookingType = 'bhasma';
                document.getElementById('modalTitle').textContent = 'Book Bhasma Aarti VIP Pass';
                document.getElementById('bookingModal').style.display = 'flex';
            }
        }
        
        function requestLivePuja(pujaType) {
            if (confirm('Request ' + pujaType + ' to be performed live?\n\nYou will receive notification when puja starts.')) {
                alert('Puja request submitted! We will notify you 15 minutes before.');
            }
        }
        
        function closeModal() {
            document.getElementById('bookingModal').style.display = 'none';
            document.getElementById('bookingForm').reset();
        }
        
        // Form submission
        function submitBooking(event) {
            event.preventDefault();
            
            const name = document.getElementById('devoteeName').value;
            const phone = document.getElementById('devoteePhone').value;
            const persons = document.getElementById('devoteeCount').value;
            
            // Generate token number
            const tokenNo = Math.floor(1000 + Math.random() * 9000);
            
            alert('✅ Booking Confirmed!\n\n' +
                  'Name: ' + name + '\n' +
                  'Token: #' + tokenNo + '\n' +
                  'Persons: ' + persons + '\n' +
                  'Type: ' + currentBookingType + '\n\n' +
                  'Details will be sent to your phone.');
            
            closeModal();
        }
        
        // Auto-refresh token counts
        function updateTokenCounts() {
            document.querySelectorAll('.slot-card').forEach(card => {
                const countSpan = card.querySelector('span[id^="count-"]');
                if (countSpan) {
                    const current = parseInt(countSpan.textContent);
                    if (current > 0) {
                        countSpan.textContent = current - Math.floor(Math.random() * 3);
                    }
                }
            });
        }
        
        // Update counts every 30 seconds
        setInterval(updateTokenCounts, 30000);
        
        // Initialize first section as active
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('darshan').style.display = 'block';
        });
        
        // Add animation to stats
        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target;
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current);
                }
            }, 30);
        }
        
        // Animate stats on scroll
        window.addEventListener('scroll', function() {
            const stats = document.querySelectorAll('.stat-number');
            stats.forEach(stat => {
                const rect = stat.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom > 0) {
                    const text = stat.textContent;
                    let target = 0;
                    
                    if (text.includes('K')) {
                        target = parseFloat(text.replace('K', '')) * 1000;
                    } else {
                        target = parseInt(text) || 0;
                    }
                    
                    if (!stat.dataset.animated && target > 0) {
                        stat.dataset.animated = true;
                        animateCounter(stat, target);
                    }
                }
            });
        });
    </script>
</body>
</html>