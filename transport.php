<?php
require 'config.php';
$db = new PDO('sqlite:' . DB_FILE);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicle_id = intval($_POST['vehicle_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $from = trim($_POST['from'] ?? '');
    $to = trim($_POST['to'] ?? '');
    $stmt = $db->prepare('SELECT price FROM vehicles WHERE id = ?');
    $stmt->execute([$vehicle_id]);
    $price = $stmt->fetchColumn();
    if ($vehicle_id && $name) {
        $ins = $db->prepare('INSERT INTO transport_bookings (vehicle_id, name, phone, from_loc, to_loc, amount) VALUES (?,?,?,?,?,?)');
        $ins->execute([$vehicle_id, $name, $phone, $from, $to, $price]);
        $success = 'Transport booked successfully.';
    } else {
        $error = 'Select vehicle and enter name.';
    }
}

$vehicles = $db->query('SELECT * FROM vehicles')->fetchAll(PDO::FETCH_ASSOC);
$recent = $db->query('SELECT b.*, v.name as vehicle_name FROM transport_bookings b LEFT JOIN vehicles v ON v.id = b.vehicle_id ORDER BY b.created_at DESC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Transport - Trimbakeshwar Temple</title>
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
            <h1>🚕 Book Transport</h1>
            <p>Trimbakeshwar Temple - Pickups and Drops</p>
        </div>
        
        <div class="form-container">
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="post" id="transportForm">
                <div class="form-group">
                    <label>Select Vehicle Type *</label>
                    <div class="option-box">
                        <?php foreach($vehicles as $v): ?>
                            <div class="single-option" onclick="selectItem(<?php echo $v['id']; ?>, <?php echo $v['price']; ?>)" data-id="<?php echo $v['id']; ?>">
                                <div class="opt-name">
                                    <?php echo htmlspecialchars($v['name']); ?>
                                    <span class="opt-price">₹<?php echo $v['price']; ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" name="vehicle_id" id="selectedItemId" required>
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
                        <label>Pickup Location *</label>
                        <input type="text" name="from" required placeholder="e.g. Nashik Station">
                    </div>
                    <div class="form-group">
                        <label>Drop Location *</label>
                        <input type="text" name="to" required placeholder="e.g. Temple Area">
                    </div>
                </div>
                
                <button type="submit" class="book-btn" id="bookBtn">🚕 Proceed to Book</button>
                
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
                document.getElementById('bookBtn').innerHTML = `🚕 Pay ₹${price} - Book Now`;
            }
        }
        
        document.getElementById('transportForm').addEventListener('submit', function(e) {
            if(!document.getElementById('selectedItemId').value) {
                e.preventDefault();
                alert('Please select a Vehicle Type first!');
            }
        });
    </script>
</body>
</html>
