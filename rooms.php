<?php
require 'config.php';
$db = new PDO('mysql:host=localhost;dbname=trimbakeshwar', 'root', '');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_id = intval($_POST['room_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $checkin = trim($_POST['checkin'] ?? '');
    $checkout = trim($_POST['checkout'] ?? '');
    $stmt = $db->prepare('SELECT price FROM rooms WHERE id = ?');
    $stmt->execute([$room_id]);
    $price = $stmt->fetchColumn();
    if ($room_id && $name) {
        $ins = $db->prepare('INSERT INTO room_bookings (room_id, name, phone, checkin, checkout, amount) VALUES (?,?,?,?,?,?)');
        $ins->execute([$room_id, $name, $phone, $checkin, $checkout, $price]);
        $success = 'Room booked successfully.';
    } else {
        $error = 'Select room and enter name.';
    }
}

$rooms = $db->query('SELECT * FROM rooms')->fetchAll(PDO::FETCH_ASSOC);
$recent = $db->query('SELECT b.*, r.name as room_name FROM room_bookings b LEFT JOIN rooms r ON r.id = b.room_id ORDER BY b.created_at DESC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Accommodation - Trimbakeshwar Temple</title>
    <style>
        :root {
            --saffron: #ff6b00;
            --maroon: #8b0000;
            --gold: #ffcc33;
            --brown: #3a2618;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, var(--maroon) 0%, var(--brown) 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 500px;
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(to right, var(--maroon), var(--saffron));
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .header p {
            opacity: 0.9;
            font-size: 14px;
        }
        
        .form-container {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--saffron);
            box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.1);
        }
        
        .book-btn {
            background: linear-gradient(to right, var(--maroon), var(--saffron));
            color: white;
            border: none;
            padding: 16px;
            width: 100%;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .book-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(255, 107, 0, 0.3);
        }
        
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #f87171; }
        
        /* Options style to match Seva Booking */
        .option-box {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 15px;
            max-height: 200px;
            overflow-y: auto;
        }
        
        .single-option {
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            margin-bottom: 8px;
            transition: all 0.3s;
            border: 2px solid #e2e8f0;
        }
        
        .single-option:hover { background: #f8fafc; }
        .single-option.selected { border-color: var(--saffron); background: #fff8eb; }
        
        .opt-name { font-weight: 600; color: #333; }
        .opt-price { float: right; color: #10b981; font-weight: 600; }
        
        .nav-links {
            text-align: center;
            margin-top: 20px;
        }
        .nav-links a { color: var(--saffron); text-decoration: none; font-size: 14px; }
        .nav-links a:hover { text-decoration: underline; }
        
        .form-row { display: flex; gap: 15px; }
        .form-row .form-group { flex: 1; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🛏️ Book Accommodation</h1>
            <p>Trimbakeshwar Temple - Pilgrim Guest Houses</p>
        </div>
        
        <div class="form-container">
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="post" id="roomForm">
                <div class="form-group">
                    <label>Select Room Type *</label>
                    <div class="option-box">
                        <?php foreach($rooms as $r): ?>
                            <div class="single-option" onclick="selectItem(<?php echo $r['id']; ?>, <?php echo $r['price']; ?>)" data-id="<?php echo $r['id']; ?>">
                                <div class="opt-name">
                                    <?php echo htmlspecialchars($r['name']); ?>
                                    <span class="opt-price">₹<?php echo $r['price']; ?> / day</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" name="room_id" id="selectedItemId" required>
                </div>
                
                <div class="form-group">
                    <label>Your Full Name *</label>
                    <input type="text" name="name" required placeholder="Enter your full name">
                </div>
                
                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="tel" name="phone" required placeholder="+91XXXXXXXXXX">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Check-in *</label>
                        <input type="date" name="checkin" required>
                    </div>
                    <div class="form-group">
                        <label>Check-out *</label>
                        <input type="date" name="checkout" required>
                    </div>
                </div>
                
                <button type="submit" class="book-btn" id="bookBtn">🛏️ Proceed to Book</button>
                
                <div class="nav-links">
                    <a href="index.php">← Back to Home</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        let selectedPrice = 0;
        function selectItem(id, price) {
            document.querySelectorAll('.single-option').forEach(opt => opt.classList.remove('selected'));
            const selectedOpt = document.querySelector(`.single-option[data-id="${id}"]`);
            if(selectedOpt) {
                selectedOpt.classList.add('selected');
                document.getElementById('selectedItemId').value = id;
                selectedPrice = price;
                document.getElementById('bookBtn').innerHTML = `🛏️ Pay ₹${price} - Book Now`;
            }
        }
        
        document.getElementById('roomForm').addEventListener('submit', function(e) {
            if(!document.getElementById('selectedItemId').value) {
                e.preventDefault();
                alert('Please select a Room Type first!');
            }
        });
    </script>
</body>
</html>
