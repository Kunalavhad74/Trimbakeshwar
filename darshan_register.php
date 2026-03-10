<?php
session_start();
require 'config.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* ---------- DB CONNECTION CHECK ---------- */
if (!isset($conn) || !$conn) {
    die("Database connection not initialized. Check config.php");
}

$error = '';
$success = '';

// Check if devotees table exists
$table_check = $conn->query("SHOW TABLES LIKE 'devotees'");
if ($table_check->num_rows == 0) {
    $error = "ERROR: The 'devotees' table does not exist in the database! Please run the SQL to create it.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {
    
    /* ---------- INPUTS ---------- */
    $full_name         = trim($_POST['full_name']);
    $email             = trim($_POST['email']);
    $phone             = trim($_POST['phone']);
    $password          = $_POST['password'];
    $confirm_password  = $_POST['confirm_password'];
    $address           = trim($_POST['address']);
    $city              = trim($_POST['city']);
    $state             = trim($_POST['state']);
    $pincode           = trim($_POST['pincode']);
    $country           = trim($_POST['country']);
    $gender            = $_POST['gender'] ?? NULL;
    $date_of_birth     = $_POST['date_of_birth'] ?? NULL;
    $id_proof_type     = $_POST['id_proof_type'] ?? NULL;
    $id_proof_number   = trim($_POST['id_proof_number'] ?? '');
    $gotra             = trim($_POST['gotra'] ?? '');
    $is_purohit        = isset($_POST['is_purohit']) ? 1 : 0;
    $is_trust_member   = isset($_POST['is_trust_member']) ? 1 : 0;
    
    /* ---------- VALIDATION ---------- */
    if (empty($full_name) || empty($email) || empty($phone) || empty($password)) {
        $error = "Please fill all required fields!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long!";
    } else {
        
        /* ---------- EMAIL CHECK ---------- */
        $check = $conn->prepare("SELECT id FROM devotees WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();
        
        if ($check->num_rows > 0) {
            $error = "Email already registered!";
        } else {
            
            /* ---------- PASSWORD + TOKEN ---------- */
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $verification_token = bin2hex(random_bytes(32));
            
            /* ---------- PROFILE IMAGE ---------- */
            $profile_image = NULL;
            if (!empty($_FILES['profile_image']['name'])) {
                $allowed = ['image/jpeg','image/png','image/jpg','image/gif'];
                if (in_array($_FILES['profile_image']['type'], $allowed)) {
                    $dir = "uploads/profile_images/";
                    if (!is_dir($dir)) mkdir($dir, 0777, true);
                    $profile_image = $dir . uniqid() . "_" . $_FILES['profile_image']['name'];
                    move_uploaded_file($_FILES['profile_image']['tmp_name'], $profile_image);
                }
            }
            
            /* ---------- INSERT QUERY ---------- */
            $sql = "INSERT INTO devotees (
                full_name, email, phone, password, address, city, state, pincode, country,
                gender, date_of_birth, id_proof_type, id_proof_number, gotra,
                is_purohit, is_trust_member, profile_image, verification_token, account_status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')";
            
            $stmt = $conn->prepare($sql);
            
            if ($stmt === false) {
                $error = "Prepare failed: " . $conn->error;
            } else {
                /* ---------- CORRECT BIND PARAM ---------- */
                $stmt->bind_param(
                    "ssssssssssssssiiss",
                    $full_name,
                    $email,
                    $phone,
                    $password,
                    $address,
                    $city,
                    $state,
                    $pincode,
                    $country,
                    $gender,
                    $date_of_birth,
                    $id_proof_type,
                    $id_proof_number,
                    $gotra,
                    $is_purohit,
                    $is_trust_member,
                    $profile_image,
                    $verification_token
                );
                
                if ($stmt->execute()) {
                    // Get the inserted ID
                    $devotee_id = $conn->insert_id;
                    
                    // Debug: Check what was inserted
                    error_log("Registration successful for: $email, ID: $devotee_id");
                    
                    $success = "Registration successful! Your account has been created.";
                    
                    // Clear form
                    $_POST = [];
                    
                } else {
                    $error = "Registration failed: " . $stmt->error;
                    error_log("Registration error: " . $stmt->error);
                }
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
<title>Register - Trimbakeshwar Temple</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500&family=Poppins:wght@300;400;500;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
    --saffron: #ff6b00;
    --gold: #ffcc33;
    --maroon: #8b0000;
    --dark: #0a0400;
    --cream: #f8f3e6;
    --brown: #3a2618;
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
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    position: relative;
    overflow-x: hidden;
}

body::before {
    content: 'ॐ';
    position: fixed;
    font-size: 400px;
    font-family: 'Noto Sans Devanagari', sans-serif;
    color: rgba(139, 0, 0, 0.05);
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: -1;
}

.register-container {
    width: 100%;
    max-width: 1000px;
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    display: flex;
    min-height: 700px;
}

/* Left Side - Spiritual Info */
.register-left {
    flex: 1;
    background: linear-gradient(135deg, var(--maroon) 0%, #a52a2a 100%);
    color: white;
    padding: 50px 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.register-left::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 30%, rgba(255, 204, 51, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(255, 107, 0, 0.1) 0%, transparent 50%);
}

.temple-logo {
    text-align: center;
    margin-bottom: 40px;
    position: relative;
    z-index: 1;
}

.temple-logo h1 {
    font-family: 'Noto Sans Devanagari', sans-serif;
    font-size: 2.8rem;
    color: var(--gold);
    margin-bottom: 10px;
}

.temple-logo p {
    font-size: 1.2rem;
    opacity: 0.9;
}

.spiritual-benefits {
    position: relative;
    z-index: 1;
}

.spiritual-benefits h3 {
    font-size: 1.8rem;
    color: var(--gold);
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.benefits-list {
    list-style: none;
}

.benefits-list li {
    margin-bottom: 20px;
    display: flex;
    align-items: flex-start;
    gap: 15px;
}

.benefits-list i {
    color: var(--gold);
    font-size: 1.3rem;
    margin-top: 3px;
}

.benefits-list span {
    font-size: 1.1rem;
    line-height: 1.6;
}

.divine-quote {
    margin-top: 50px;
    padding: 25px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    border-left: 4px solid var(--gold);
    position: relative;
    z-index: 1;
}

.divine-quote p {
    font-style: italic;
    font-size: 1.2rem;
    line-height: 1.8;
}

.divine-quote cite {
    display: block;
    margin-top: 15px;
    text-align: right;
    color: var(--gold);
}

/* Right Side - Registration Form */
.register-right {
    flex: 1.2;
    padding: 40px;
    overflow-y: auto;
    max-height: 700px;
}

.register-header {
    text-align: center;
    margin-bottom: 30px;
}

.register-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 2.5rem;
    color: var(--maroon);
    margin-bottom: 10px;
}

.register-header p {
    color: #666;
    font-size: 1.1rem;
}

/* Messages */
.message {
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 25px;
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

/* Form Styles */
.registration-form {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
}

.form-group {
    margin-bottom: 0;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: var(--brown);
    font-weight: 500;
    font-size: 1rem;
}

.form-group label .required {
    color: #ff4444;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 14px 18px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 1rem;
    font-family: 'Poppins', sans-serif;
    transition: all 0.3s;
    background: #fafafa;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--maroon);
    background: white;
    box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
}

.form-group textarea {
    min-height: 100px;
    resize: vertical;
}

/* Profile Image Upload */
.profile-upload {
    position: relative;
}

.profile-preview {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: #f5f5f5;
    border: 3px solid var(--gold);
    overflow: hidden;
    margin: 15px auto;
    position: relative;
}

.profile-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profile-preview .default-avatar {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #999;
    font-size: 3rem;
}

.upload-btn {
    display: block;
    width: 200px;
    margin: 0 auto;
    padding: 12px;
    background: var(--maroon);
    color: white;
    text-align: center;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
    border: none;
    font-family: inherit;
    font-size: 1rem;
}

.upload-btn:hover {
    background: #700000;
    transform: translateY(-2px);
}

/* Checkbox Styles */
.checkbox-group {
    display: flex;
    align-items: center;
    gap: 10px;
}

.checkbox-group input[type="checkbox"] {
    width: auto;
    transform: scale(1.2);
}

/* Terms and Conditions */
.terms {
    grid-column: 1 / -1;
    padding: 20px;
    background: #f9f9f9;
    border-radius: 10px;
    border-left: 4px solid var(--gold);
}

.terms p {
    margin-bottom: 15px;
    line-height: 1.6;
}

.terms a {
    color: var(--maroon);
    text-decoration: none;
    font-weight: 500;
}

.terms a:hover {
    text-decoration: underline;
}

/* Submit Button */
.submit-btn {
    grid-column: 1 / -1;
    background: linear-gradient(135deg, var(--saffron), var(--gold));
    color: white;
    border: none;
    padding: 18px;
    border-radius: 12px;
    font-size: 1.2rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    font-family: 'Poppins', sans-serif;
    letter-spacing: 1px;
    margin-top: 20px;
    position: relative;
    overflow: hidden;
}

.submit-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(255, 107, 0, 0.3);
}

.submit-btn:active {
    transform: translateY(-1px);
}

.submit-btn::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 5px;
    height: 5px;
    background: rgba(255, 255, 255, 0.5);
    opacity: 0;
    border-radius: 100%;
    transform: scale(1, 1) translate(-50%);
    transform-origin: 50% 50%;
}

.submit-btn:focus:not(:active)::after {
    animation: ripple 1s ease-out;
}

@keyframes ripple {
    0% {
        transform: scale(0, 0);
        opacity: 0.5;
    }
    100% {
        transform: scale(20, 20);
        opacity: 0;
    }
}

/* Login Link */
.login-link {
    text-align: center;
    margin-top: 30px;
    color: #666;
    font-size: 1.1rem;
}

.login-link a {
    color: var(--maroon);
    text-decoration: none;
    font-weight: 600;
    margin-left: 5px;
}

.login-link a:hover {
    text-decoration: underline;
}

/* Password Strength Indicator */
.password-strength {
    height: 5px;
    background: #e0e0e0;
    border-radius: 3px;
    margin-top: 8px;
    overflow: hidden;
}

.strength-bar {
    height: 100%;
    width: 0%;
    transition: width 0.3s, background 0.3s;
}

.strength-weak { width: 25%; background: #ff4444; }
.strength-fair { width: 50%; background: #ffa726; }
.strength-good { width: 75%; background: #29b6f6; }
.strength-strong { width: 100%; background: #4caf50; }

.strength-text {
    font-size: 0.85rem;
    margin-top: 5px;
    text-align: right;
}

/* Responsive Design */
@media (max-width: 900px) {
    .register-container {
        flex-direction: column;
    }
    
    .register-left {
        padding: 40px 30px;
    }
    
    .registration-form {
        grid-template-columns: 1fr;
    }
    
    .form-group.full-width {
        grid-column: 1;
    }
}

@media (max-width: 480px) {
    .register-right {
        padding: 30px 20px;
    }
    
    .temple-logo h1 {
        font-size: 2.2rem;
    }
    
    .register-header h2 {
        font-size: 2rem;
    }
}
</style>
</head>

<body>

<div class="register-container">
    <!-- Left Side - Spiritual Information -->
    <div class="register-left">
        <div class="temple-logo">
            <h1>श्री त्र्यंबकेश्वर</h1>
            <p>Trimbakeshwar Jyotirlinga Temple</p>
        </div>
        
        <div class="spiritual-benefits">
            <h3><i class="fas fa-hands-praying"></i> Benefits of Registration</h3>
            <ul class="benefits-list">
                <li>
                    <i class="fas fa-calendar-check"></i>
                    <span><strong>Fast Track Darshan:</strong> Book darshan slots online with priority access</span>
                </li>
                <li>
                    <i class="fas fa-fire"></i>
                    <span><strong>Pooja Booking:</strong> Perform Rudrabhishek and other rituals online</span>
                </li>
                <li>
                    <i class="fas fa-hotel"></i>
                    <span><strong>Accommodation:</strong> Reserve rooms in temple guest houses</span>
                </li>
                <li>
                    <i class="fas fa-bell"></i>
                    <span><strong>Festival Updates:</strong> Get notifications about special events</span>
                </li>
                <li>
                    <i class="fas fa-donate"></i>
                    <span><strong>Online Donations:</strong> Make secure donations for temple activities</span>
                </li>
                <li>
                    <i class="fas fa-history"></i>
                    <span><strong>Pilgrimage History:</strong> Keep track of your temple visits and services</span>
                </li>
            </ul>
        </div>
        
        <div class="divine-quote">
            <p>"त्र्यंबकं यजामहे सुगन्धिं पुष्टिवर्धनम्। उर्वारुकमिव बन्धनान् मृत्योर्मुक्षीय माऽमृतात्॥"</p>
            <cite>- Trimbakeshwar Maha Mantra</cite>
        </div>
    </div>
    
    <!-- Right Side - Registration Form -->
    <div class="register-right">
        <div class="register-header">
            <h2>Create Devotee Account</h2>
            <p>Join the divine community of Trimbakeshwar Temple</p>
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
        
        <form class="registration-form" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
            <!-- Personal Information -->
            <div class="form-group">
                <label>Full Name <span class="required">*</span></label>
                <input type="text" name="full_name" required 
                       value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>"
                       placeholder="Enter your full name">
            </div>
            
            <div class="form-group">
                <label>Email Address <span class="required">*</span></label>
                <input type="email" name="email" required 
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                       placeholder="example@email.com">
            </div>
            
            <div class="form-group">
                <label>Phone Number <span class="required">*</span></label>
                <input type="tel" name="phone" required 
                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                       placeholder="+91 9876543210">
            </div>
            
            <div class="form-group">
                <label>Gender <span class="required">*</span></label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male" <?php echo ($_POST['gender'] ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo ($_POST['gender'] ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                    <option value="Other" <?php echo ($_POST['gender'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="date_of_birth" 
                       value="<?php echo htmlspecialchars($_POST['date_of_birth'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label>Gotra (Optional)</label>
                <input type="text" name="gotra" 
                       value="<?php echo htmlspecialchars($_POST['gotra'] ?? ''); ?>"
                       placeholder="Enter your Gotra">
            </div>
            
            <!-- Password Section -->
            <div class="form-group">
                <label>Password <span class="required">*</span></label>
                <input type="password" name="password" id="password" required 
                       placeholder="At least 6 characters"
                       onkeyup="checkPasswordStrength()">
                <div class="password-strength">
                    <div class="strength-bar" id="strength-bar"></div>
                </div>
                <div class="strength-text" id="strength-text"></div>
            </div>
            
            <div class="form-group">
                <label>Confirm Password <span class="required">*</span></label>
                <input type="password" name="confirm_password" id="confirm_password" required 
                       placeholder="Re-enter your password"
                       onkeyup="checkPasswordMatch()">
                <div id="password-match" style="font-size: 0.85rem; margin-top: 5px;"></div>
            </div>
            
            <!-- Profile Image -->
            <div class="form-group full-width profile-upload">
                <label>Profile Image (Optional)</label>
                <div class="profile-preview" id="profile-preview">
                    <div class="default-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                </div>
                <input type="file" name="profile_image" id="profile_image" 
                       accept="image/*" style="display: none;" onchange="previewImage(this)">
                <button type="button" class="upload-btn" onclick="document.getElementById('profile_image').click()">
                    <i class="fas fa-upload"></i> Upload Photo
                </button>
            </div>
            
            <!-- Address Information -->
            <div class="form-group full-width">
                <label>Address <span class="required">*</span></label>
                <textarea name="address" required placeholder="Enter your complete address"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-group">
                <label>City <span class="required">*</span></label>
                <input type="text" name="city" required 
                       value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>"
                       placeholder="Enter city">
            </div>
            
            <div class="form-group">
                <label>State <span class="required">*</span></label>
                <input type="text" name="state" required 
                       value="<?php echo htmlspecialchars($_POST['state'] ?? ''); ?>"
                       placeholder="Enter state">
            </div>
            
            <div class="form-group">
                <label>Pincode <span class="required">*</span></label>
                <input type="text" name="pincode" required 
                       value="<?php echo htmlspecialchars($_POST['pincode'] ?? ''); ?>"
                       placeholder="Enter pincode">
            </div>
            
            <div class="form-group">
                <label>Country <span class="required">*</span></label>
                <select name="country" required>
                    <option value="India" <?php echo ($_POST['country'] ?? '') == 'India' ? 'selected' : ''; ?>>India</option>
                    <option value="Other" <?php echo ($_POST['country'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                </select>
            </div>
            
            <!-- ID Proof -->
            <div class="form-group">
                <label>ID Proof Type</label>
                <select name="id_proof_type">
                    <option value="">Select ID Type</option>
                    <option value="Aadhar" <?php echo ($_POST['id_proof_type'] ?? '') == 'Aadhar' ? 'selected' : ''; ?>>Aadhar Card</option>
                    <option value="PAN" <?php echo ($_POST['id_proof_type'] ?? '') == 'PAN' ? 'selected' : ''; ?>>PAN Card</option>
                    <option value="Passport" <?php echo ($_POST['id_proof_type'] ?? '') == 'Passport' ? 'selected' : ''; ?>>Passport</option>
                    <option value="Driving License" <?php echo ($_POST['id_proof_type'] ?? '') == 'Driving License' ? 'selected' : ''; ?>>Driving License</option>
                    <option value="Voter ID" <?php echo ($_POST['id_proof_type'] ?? '') == 'Voter ID' ? 'selected' : ''; ?>>Voter ID</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>ID Proof Number</label>
                <input type="text" name="id_proof_number" 
                       value="<?php echo htmlspecialchars($_POST['id_proof_number'] ?? ''); ?>"
                       placeholder="Enter ID number">
            </div>
            
            <!-- Special Categories -->
            <div class="form-group full-width">
                <div class="checkbox-group">
                    <input type="checkbox" name="is_purohit" id="is_purohit" value="1"
                           <?php echo ($_POST['is_purohit'] ?? '') ? 'checked' : ''; ?>>
                    <label for="is_purohit">I am a Purohit/Priest</label>
                </div>
                <div class="checkbox-group">
                    <input type="checkbox" name="is_trust_member" id="is_trust_member" value="1"
                           <?php echo ($_POST['is_trust_member'] ?? '') ? 'checked' : ''; ?>>
                    <label for="is_trust_member">I am a Temple Trust Member</label>
                </div>
            </div>
            
            <!-- Terms and Conditions -->
            <div class="form-group full-width terms">
                <p>By creating an account, you agree to our <a href="terms.php">Terms & Conditions</a> and <a href="privacy.php">Privacy Policy</a>.</p>
                <p>Your personal information will be kept confidential and used only for temple-related activities.</p>
                <div class="checkbox-group">
                    <input type="checkbox" name="agree_terms" id="agree_terms" required>
                    <label for="agree_terms">I agree to the terms and conditions <span class="required">*</span></label>
                </div>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" class="submit-btn">
                <i class="fas fa-user-plus"></i> Create Devotee Account
            </button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="Darshan_login.php">Login here</a>
        </div>
    </div>
</div>

<script>
// Preview uploaded image
function previewImage(input) {
    const preview = document.getElementById('profile-preview');
    const file = input.files[0];
    
    if (file) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Profile Preview">`;
        }
        
        reader.readAsDataURL(file);
    }
}

// Password strength checker
function checkPasswordStrength() {
    const password = document.getElementById('password').value;
    const strengthBar = document.getElementById('strength-bar');
    const strengthText = document.getElementById('strength-text');
    
    // Reset
    strengthBar.className = 'strength-bar';
    strengthBar.style.width = '0%';
    strengthText.textContent = '';
    
    if (password.length === 0) return;
    
    let strength = 0;
    let text = '';
    
    // Length check
    if (password.length >= 6) strength += 25;
    
    // Lowercase check
    if (/[a-z]/.test(password)) strength += 25;
    
    // Uppercase check
    if (/[A-Z]/.test(password)) strength += 25;
    
    // Number/Special char check
    if (/[0-9!@#$%^&*]/.test(password)) strength += 25;
    
    // Set strength level
    if (strength <= 25) {
        strengthBar.className = 'strength-bar strength-weak';
        text = 'Weak';
    } else if (strength <= 50) {
        strengthBar.className = 'strength-bar strength-fair';
        text = 'Fair';
    } else if (strength <= 75) {
        strengthBar.className = 'strength-bar strength-good';
        text = 'Good';
    } else {
        strengthBar.className = 'strength-bar strength-strong';
        text = 'Strong';
    }
    
    strengthBar.style.width = strength + '%';
    strengthText.textContent = text;
    strengthText.style.color = getComputedStyle(strengthBar).backgroundColor;
}

// Password match checker
function checkPasswordMatch() {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const matchDiv = document.getElementById('password-match');
    
    if (confirmPassword.length === 0) {
        matchDiv.textContent = '';
        matchDiv.style.color = '';
        return;
    }
    
    if (password === confirmPassword) {
        matchDiv.innerHTML = '<i class="fas fa-check-circle"></i> Passwords match';
        matchDiv.style.color = '#4caf50';
    } else {
        matchDiv.innerHTML = '<i class="fas fa-times-circle"></i> Passwords do not match';
        matchDiv.style.color = '#ff4444';
    }
}

// Form validation
function validateForm() {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const agreeTerms = document.getElementById('agree_terms').checked;
    
    // Check password match
    if (password !== confirmPassword) {
        alert('Passwords do not match!');
        return false;
    }
    
    // Check password length
    if (password.length < 6) {
        alert('Password must be at least 6 characters long!');
        return false;
    }
    
    // Check terms agreement
    if (!agreeTerms) {
        alert('You must agree to the terms and conditions!');
        return false;
    }
    
    return true;
}

// Set max date for date of birth (minimum 5 years old)
window.onload = function() {
    const today = new Date();
    const maxDate = new Date(today.getFullYear() - 5, today.getMonth(), today.getDate());
    const dobInput = document.querySelector('input[name="date_of_birth"]');
    if (dobInput) {
        dobInput.max = maxDate.toISOString().split('T')[0];
    }
    
    // Initialize password strength
    checkPasswordStrength();
    checkPasswordMatch();
}

// Add floating om symbols
function createOmSymbols() {
    const body = document.body;
    for (let i = 0; i < 20; i++) {
        const om = document.createElement('div');
        om.textContent = 'ॐ';
        om.style.position = 'fixed';
        om.style.fontSize = (Math.random() * 20 + 15) + 'px';
        om.style.color = 'rgba(139, 0, 0, 0.1)';
        om.style.left = Math.random() * 100 + 'vw';
        om.style.top = Math.random() * 100 + 'vh';
        om.style.pointerEvents = 'none';
        om.style.zIndex = '-1';
        om.style.fontFamily = "'Noto Sans Devanagari', sans-serif";
        body.appendChild(om);
    }
}

createOmSymbols();
</script>

</body>
</html>