<?php
session_start();
require_once 'config.php'; // Your database config

// Initialize variables
$errors = [];
$booking_data = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $seva_id = $_POST['seva_id'];
    $booking_date = $_POST['booking_date'];
    $gotra = trim($_POST['gotra']);
    $no_of_people = $_POST['no_of_people'];
    $address = trim($_POST['address']);
    $special_requests = trim($_POST['special_requests']);
    
    // Validation
    if (empty($full_name)) $errors[] = "Full name is required";
    if (empty($phone)) $errors[] = "Phone number is required";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    if (empty($seva_id)) $errors[] = "Please select a seva";
    if (empty($booking_date)) $errors[] = "Booking date is required";
    
    if (empty($errors)) {
        // Generate booking ID
        $booking_id = 'SEVA' . date('Ymd') . rand(1000, 9999);
        
        // Get seva details
        $seva_stmt = $conn->prepare("SELECT seva_name, price FROM seva_types WHERE id = ?");
        $seva_stmt->bind_param("i", $seva_id);
        $seva_stmt->execute();
        $seva_result = $seva_stmt->get_result();
        $seva = $seva_result->fetch_assoc();
        $seva_stmt->close();
        
        $total_amount = $seva['price'] * $no_of_people;
        
        // Store booking data in session for payment page
        $_SESSION['booking_data'] = [
            'booking_id' => $booking_id,
            'seva_id' => $seva_id,
            'seva_name' => $seva['seva_name'],
            'seva_price' => $seva['price'],
            'booking_date' => $booking_date,
            'full_name' => $full_name,
            'phone' => $phone,
            'email' => $email,
            'gotra' => $gotra,
            'no_of_people' => $no_of_people,
            'address' => $address,
            'special_requests' => $special_requests,
            'total_amount' => $total_amount,
            'net_amount' => $total_amount
        ];
        
        // Redirect to payment page
        header("Location: payment.php");
        exit();
    }
}

// Fetch available sevas
$seva_query = "SELECT id, seva_name, price, description FROM seva_types WHERE is_available = 1 ORDER BY category_id, price";
$seva_result = $conn->query($seva_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Seva - Trimbakeshwar Temple</title>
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
        
        .form-group textarea {
            min-height: 80px;
            resize: vertical;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        .seva-options {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 15px;
            max-height: 200px;
            overflow-y: auto;
        }
        
        .seva-option {
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            margin-bottom: 8px;
            transition: all 0.3s;
            border: 2px solid #e2e8f0;
        }
        
        .seva-option:hover {
            background: #f8fafc;
        }
        
        .seva-option.selected {
            border-color: var(--saffron);
            background: #fff8eb;
        }
        
        .seva-name {
            font-weight: 600;
            color: #333;
        }
        
        .seva-price {
            float: right;
            color: #10b981;
            font-weight: 600;
        }
        
        .seva-desc {
            font-size: 12px;
            color: #666;
            margin-top: 4px;
        }
        
        .book-btn {
            background: linear-gradient(to right, var(--maroon), var(--saffron));
            color: white;
            border: false;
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
        
        .book-btn:active {
            transform: translateY(0);
        }
        
        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #f87171;
        }
        
        @media (max-width: 480px) {
            .container {
                border-radius: 15px;
            }
            
            .header {
                padding: 20px;
            }
            
            .form-container {
                padding: 20px;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🛕 Book Seva</h1>
            <p>Trimbakeshwar Temple - Divine Service Registration</p>
        </div>
        
        <div class="form-container">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" 
                               value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" 
                               required placeholder="Enter your full name">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" 
                               required placeholder="+91XXXXXXXXXX">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" 
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                           required placeholder="your@email.com">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="gotra">Gotra (Optional)</label>
                        <input type="text" id="gotra" name="gotra" 
                               value="<?php echo htmlspecialchars($_POST['gotra'] ?? ''); ?>" 
                               placeholder="Your gotra">
                    </div>
                    
                    <div class="form-group">
                        <label for="no_of_people">Number of People *</label>
                        <select id="no_of_people" name="no_of_people" required>
                            <option value="1" <?php echo ($_POST['no_of_people'] ?? 1) == 1 ? 'selected' : ''; ?>>1 Person</option>
                            <option value="2" <?php echo ($_POST['no_of_people'] ?? 1) == 2 ? 'selected' : ''; ?>>2 People</option>
                            <option value="3" <?php echo ($_POST['no_of_people'] ?? 1) == 3 ? 'selected' : ''; ?>>3 People</option>
                            <option value="4" <?php echo ($_POST['no_of_people'] ?? 1) == 4 ? 'selected' : ''; ?>>4 People</option>
                            <option value="5" <?php echo ($_POST['no_of_people'] ?? 1) == 5 ? 'selected' : ''; ?>>5 People</option>
                            <option value="6" <?php echo ($_POST['no_of_people'] ?? 1) == 6 ? 'selected' : ''; ?>>6 People</option>
                            <option value="7" <?php echo ($_POST['no_of_people'] ?? 1) == 7 ? 'selected' : ''; ?>>7 People</option>
                            <option value="8" <?php echo ($_POST['no_of_people'] ?? 1) == 8 ? 'selected' : ''; ?>>8 People</option>
                            <option value="9" <?php echo ($_POST['no_of_people'] ?? 1) == 9 ? 'selected' : ''; ?>>9 People</option>
                            <option value="10" <?php echo ($_POST['no_of_people'] ?? 1) == 10 ? 'selected' : ''; ?>>10 People</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="booking_date">Booking Date *</label>
                    <input type="date" id="booking_date" name="booking_date" 
                           value="<?php echo htmlspecialchars($_POST['booking_date'] ?? date('Y-m-d')); ?>" 
                           required min="<?php echo date('Y-m-d'); ?>">
                </div>
                
                <div class="form-group">
                    <label for="seva_id">Select Seva *</label>
                    <div class="seva-options" id="sevaOptions">
                        <?php while ($seva = $seva_result->fetch_assoc()): ?>
                            <div class="seva-option" onclick="selectSeva(<?php echo $seva['id']; ?>)" 
                                 data-id="<?php echo $seva['id']; ?>"
                                 data-price="<?php echo $seva['price']; ?>"
                                 data-name="<?php echo htmlspecialchars($seva['seva_name']); ?>">
                                <div class="seva-name">
                                    <?php echo htmlspecialchars($seva['seva_name']); ?>
                                    <span class="seva-price">₹<?php echo $seva['price']; ?></span>
                                </div>
                                <?php if (!empty($seva['description'])): ?>
                                    <div class="seva-desc"><?php echo htmlspecialchars($seva['description']); ?></div>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <input type="hidden" name="seva_id" id="selectedSeva" required>
                </div>
                
                <div class="form-group">
                    <label for="address">Address (Optional)</label>
                    <textarea id="address" name="address" 
                              placeholder="Your complete address"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="special_requests">Special Requests (Optional)</label>
                    <textarea id="special_requests" name="special_requests" 
                              placeholder="Any special requests or instructions"><?php echo htmlspecialchars($_POST['special_requests'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit" class="book-btn" id="bookButton">
                    📿 Proceed to Payment
                </button>
                
                <p style="text-align: center; margin-top: 15px; color: #666; font-size: 12px;">
                    * Required fields<br>
                    You will be redirected to payment page after submitting
                </p>
            </form>
        </div>
    </div>
    
    <script>
        // Set min date to today
        document.getElementById('booking_date').min = new Date().toISOString().split('T')[0];
        
        // Auto-select tomorrow as default date
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        document.getElementById('booking_date').value = tomorrow.toISOString().split('T')[0];
        
        // Seva selection
        let selectedSeva = null;
        let selectedSevaPrice = 0;
        
        function selectSeva(sevaId) {
            // Remove selected class from all options
            document.querySelectorAll('.seva-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            // Add selected class to clicked option
            const selectedOption = document.querySelector(`.seva-option[data-id="${sevaId}"]`);
            if (selectedOption) {
                selectedOption.classList.add('selected');
                selectedSeva = sevaId;
                selectedSevaPrice = selectedOption.dataset.price;
                document.getElementById('selectedSeva').value = sevaId;
                
                // Update button text with price
                updateBookButton();
            }
        }
        
        function updateBookButton() {
            const bookButton = document.getElementById('bookButton');
            const peopleCount = document.getElementById('no_of_people').value;
            const totalAmount = selectedSevaPrice * peopleCount;
            
            if (selectedSeva) {
                bookButton.innerHTML = `📿 Pay ₹${totalAmount} - Continue`;
            } else {
                bookButton.innerHTML = '📿 Proceed to Payment';
            }
        }
        
        // Update total when people count changes
        document.getElementById('no_of_people').addEventListener('change', updateBookButton);
        
        // Form validation before submission
        document.querySelector('form').addEventListener('submit', function(e) {
            const fullName = document.getElementById('full_name').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const email = document.getElementById('email').value.trim();
            const sevaId = document.getElementById('selectedSeva').value;
            
            if (!fullName || !phone || !email || !sevaId) {
                e.preventDefault();
                alert('Please fill all required fields (*)');
                return false;
            }
            
            if (!/^[+]?[0-9]{10,15}$/.test(phone.replace(/[\s\-]/g, ''))) {
                e.preventDefault();
                alert('Please enter a valid phone number');
                return false;
            }
            
            return true;
        });
    </script>
</body>
</html>