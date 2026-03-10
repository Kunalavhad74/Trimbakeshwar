<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Get user details
$user_stmt = $conn->prepare("SELECT full_name, phone FROM devotees WHERE id = ?");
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
    WHERE dt.devotee_id = ? 
    ORDER BY dt.issued_at DESC 
    LIMIT 5
");
$tokens_stmt->bind_param("i", $user_id);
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
        
        // Get next token number for this slot
        $token_stmt = $conn->prepare("SELECT COALESCE(MAX(token_no), 0) + 1 as next_token FROM darshan_tokens WHERE slot_id = ?");
        $token_stmt->bind_param("i", $slot_id);
        $token_stmt->execute();
        $token_result = $token_stmt->get_result();
        $next_token = $token_result->fetch_assoc()['next_token'];
        
        // Check if max tokens reached
        $count_stmt = $conn->prepare("SELECT COUNT(*) as token_count FROM darshan_tokens WHERE slot_id = ?");
        $count_stmt->bind_param("i", $slot_id);
        $count_stmt->execute();
        $count_result = $count_stmt->get_result();
        $token_count = $count_result->fetch_assoc()['token_count'];
        
        if ($token_count >= $slot['max_tokens']) {
            $error = "Sorry, this slot is fully booked!";
        } else {
            // Book the token
            $book_stmt = $conn->prepare("
                INSERT INTO darshan_tokens (slot_id, devotee_id, name, phone, token_no, status) 
                VALUES (?, ?, ?, ?, ?, 'Pending')
            ");
            $book_stmt->bind_param(
                "iissi",
                $slot_id,
                $user_id,
                $user['full_name'],
                $user['phone'],
                $next_token
            );
            
            if ($book_stmt->execute()) {
                $success = "Darshan token booked successfully! Your token number is: " . $next_token;
                
                // Refresh recent tokens
                $tokens_stmt->execute();
                $tokens_result = $tokens_stmt->get_result();
                $recent_tokens = $tokens_result->fetch_all(MYSQLI_ASSOC);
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
<title>Book Darshan - Trimbakeshwar Temple</title>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500&family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --saffron: #ff6b00;
    --gold: #ffcc33;
    --maroon: #8b0000;
    --dark: #0a0400;
    --cream: #f8f3e6;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #f9f5eb 0%, #fff8e1 100%);
    min-height: 100vh;
    padding: 20px;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
}

.header {
    text-align: center;
    margin-bottom: 40px;
    padding: 20px;
    background: linear-gradient(135deg, var(--maroon) 0%, #a52a2a 100%);
    color: white;
    border-radius: 15px;
    position: relative;
    overflow: hidden;
}

.header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 20% 30%, rgba(255, 204, 51, 0.1) 0%, transparent 50%);
}

.header h1 {
    font-family: 'Noto Sans Devanagari', sans-serif;
    font-size: 2.5rem;
    color: var(--gold);
    margin-bottom: 10px;
    position: relative;
}

.user-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.user-details h2 {
    color: var(--maroon);
    margin-bottom: 5px;
}

.message {
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
    text-align: center;
    font-weight: 500;
}

.error-message {
    background: #ffebee;
    color: #c62828;
    border-left: 4px solid #c62828;
}

.success-message {
    background: #e8f5e9;
    color: #2e7d32;
    border-left: 4px solid #2e7d32;
}

.section {
    background: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.section h2 {
    color: var(--maroon);
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section p {
    color: #666;
    margin-bottom: 25px;
}

.darshan-slots {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.slot-card {
    background: linear-gradient(135deg, #f8f3e6 0%, #fff8e1 100%);
    padding: 25px;
    border-radius: 10px;
    border: 2px solid var(--gold);
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
}

.slot-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(139,0,0,0.15);
}

.slot-card h3 {
    color: var(--maroon);
    margin-bottom: 15px;
    font-size: 1.5rem;
}

.slot-time {
    font-size: 1.2rem;
    color: var(--saffron);
    font-weight: 600;
    margin-bottom: 15px;
    padding: 10px;
    background: rgba(255, 107, 0, 0.1);
    border-radius: 8px;
}

.book-btn {
    background: linear-gradient(135deg, var(--maroon), #a52a2a);
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 15px;
}

.book-btn:hover {
    background: linear-gradient(135deg, #700000, var(--maroon));
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(139,0,0,0.3);
}

.recent-tokens {
    margin-top: 30px;
    padding: 20px;
    background: rgba(139,0,0,0.05);
    border-radius: 10px;
}

.token-list {
    display: grid;
    gap: 10px;
}

.token-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px;
    background: rgba(255,255,255,0.9);
    border-radius: 8px;
    border-left: 4px solid var(--gold);
}

.token-no {
    font-weight: bold;
    color: var(--maroon);
    font-size: 1.1rem;
}

.token-slot {
    color: #555;
}

.status-pending {
    color: #ff9800;
    background: rgba(255, 152, 0, 0.1);
    padding: 5px 15px;
    border-radius: 20px;
    font-weight: 500;
}

.status-served {
    color: #4caf50;
    background: rgba(76, 175, 80, 0.1);
    padding: 5px 15px;
    border-radius: 20px;
    font-weight: 500;
}

.back-btn {
    display: inline-block;
    margin-top: 20px;
    color: var(--maroon);
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

.back-btn:hover {
    text-decoration: underline;
}

.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 1000;
    align-items: center;
    justify-content: center;
}

.modal-content {
    background: white;
    padding: 40px;
    border-radius: 15px;
    max-width: 500px;
    width: 90%;
    text-align: center;
    position: relative;
}

.close-modal {
    position: absolute;
    top: 15px;
    right: 15px;
    font-size: 1.5rem;
    cursor: pointer;
    color: #666;
}

.confirm-btn {
    background: linear-gradient(135deg, var(--maroon), #a52a2a);
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 8px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    margin-top: 20px;
}

.cancel-btn {
    background: #f5f5f5;
    color: #666;
    border: none;
    padding: 12px 30px;
    border-radius: 8px;
    font-size: 1.1rem;
    cursor: pointer;
    margin-top: 10px;
    margin-left: 10px;
}

@media (max-width: 768px) {
    .darshan-slots {
        grid-template-columns: 1fr;
    }
    
    .user-info {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .token-item {
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }
}
</style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>श्री त्र्यंबकेश्वर दर्शन</h1>
        <p>Book your divine darshan at Trimbakeshwar Temple</p>
    </div>
    
    <div class="user-info">
        <div class="user-details">
            <h2><?php echo htmlspecialchars($user['full_name']); ?></h2>
            <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($user['phone']); ?></p>
        </div>
        <div>
            <a href="dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
    
    <?php if ($error): ?>
        <div class="message error-message">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="message success-message">
            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>
    
    <div class="section">
        <h2><i class="fas fa-ticket-alt"></i> Book Darshan Token</h2>
        <p>Select a time slot for your divine darshan. Tokens are issued on first-come-first-served basis.</p>
        
        <div class="darshan-slots">
            <?php foreach($darshan_slots as $slot): 
                // Get token count for this slot
                $count_stmt = $conn->prepare("SELECT COUNT(*) as token_count FROM darshan_tokens WHERE slot_id = ?");
                $count_stmt->bind_param("i", $slot['id']);
                $count_stmt->execute();
                $count_result = $count_stmt->get_result();
                $token_count = $count_result->fetch_assoc()['token_count'];
                $available = $slot['max_tokens'] - $token_count;
            ?>
            <div class="slot-card">
                <h3><?php echo htmlspecialchars($slot['name']); ?></h3>
                <div class="slot-time">
                    <?php echo date("g:i A", strtotime($slot['start_time'])); ?> - 
                    <?php echo date("g:i A", strtotime($slot['end_time'])); ?>
                </div>
                <p>Available Tokens: <span style="font-weight:bold; color:<?php echo $available > 0 ? 'green' : 'red'; ?>">
                    <?php echo $available; ?> / <?php echo $slot['max_tokens']; ?>
                </span></p>
                
                <?php if ($available > 0): ?>
                <form method="POST" style="margin:0;">
                    <input type="hidden" name="slot_id" value="<?php echo $slot['id']; ?>">
                    <button type="submit" name="book_darshan" class="book-btn">
                        <i class="fas fa-bookmark"></i> Book Token
                    </button>
                </form>
                <?php else: ?>
                <button class="book-btn" style="background:#ccc; cursor:not-allowed;" disabled>
                    <i class="fas fa-times-circle"></i> Fully Booked
                </button>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <?php if (!empty($recent_tokens)): ?>
    <div class="section">
        <h2><i class="fas fa-history"></i> Recent Token Bookings</h2>
        <div class="recent-tokens">
            <div class="token-list">
                <?php foreach($recent_tokens as $token): ?>
                <div class="token-item">
                    <div class="token-no">Token #<?php echo $token['token_no']; ?></div>
                    <div class="token-slot"><?php echo htmlspecialchars($token['slot_name']); ?></div>
                    <div>Booked: <?php echo date("d M, g:i A", strtotime($token['issued_at'])); ?></div>
                    <div class="status-<?php echo strtolower($token['status']); ?>">
                        <?php echo $token['status']; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
// JavaScript for booking confirmation
function bookDarshan(slotId) {
    if (confirm("Are you sure you want to book this darshan slot?")) {
        document.getElementById('slot-' + slotId).submit();
    }
}

// Show booking confirmation
document.querySelectorAll('.book-btn').forEach(button => {
    button.addEventListener('click', function(e) {
        if (this.disabled) return;
        const slotId = this.closest('form').querySelector('input[name="slot_id"]').value;
        if (!confirm(`Book ${this.closest('.slot-card').querySelector('h3').textContent} slot?`)) {
            e.preventDefault();
        }
    });
});
</script>

</body>
</html>