<?php
session_start();
require 'config.php';

$error = '';

// Already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: Darshan_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    if (empty($email) || empty($password)) {
        $error = "Please enter email and password!";
    } else {
        
        // ✅ SIMPLE CHECK: email + password from DB
        $stmt = $conn->prepare(
            "SELECT id, full_name, email, profile_image
             FROM devotees
             WHERE email = ? AND password = ?"
            );
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            
            $user = $result->fetch_assoc();
            
            // ✅ LOGIN
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_image'] = $user['profile_image'];
            $_SESSION['logged_in']  = true;
            
            // Update last login
            $update_stmt = $conn->prepare(
                "UPDATE devotees SET last_login = NOW() WHERE id = ?"
                );
            $update_stmt->bind_param("i", $user['id']);
            $update_stmt->execute();
            
            header("Location: darshan.php");
            exit();
            
        } else {
            $error = "Invalid email or password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Trimbakeshwar Temple</title>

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

body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #f9f5eb 0%, #fff8e1 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    position: relative;
}

body::before {
    content: 'ॐ';
    position: fixed;
    font-size: 300px;
    font-family: 'Noto Sans Devanagari', sans-serif;
    color: rgba(139, 0, 0, 0.05);
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: -1;
}

.login-container {
    width: 100%;
    max-width: 450px;
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
}

.login-header {
    background: linear-gradient(135deg, var(--maroon) 0%, #a52a2a 100%);
    color: white;
    padding: 40px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.login-header::before {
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
    position: relative;
    z-index: 1;
}

.temple-logo h1 {
    font-family: 'Noto Sans Devanagari', sans-serif;
    font-size: 2.5rem;
    color: var(--gold);
    margin-bottom: 10px;
}

.temple-logo p {
    font-size: 1.1rem;
    opacity: 0.9;
}

.login-body {
    padding: 40px;
}

.login-title {
    text-align: center;
    margin-bottom: 30px;
}

.login-title h2 {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    color: var(--maroon);
    margin-bottom: 10px;
}

.login-title p {
    color: #666;
}

.error-message {
    background: #ffebee;
    color: #c62828;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 25px;
    text-align: center;
    border-left: 4px solid #c62828;
}

.login-form .form-group {
    margin-bottom: 25px;
}

.login-form label {
    display: block;
    margin-bottom: 8px;
    color: #555;
    font-weight: 500;
}

.login-form input {
    width: 100%;
    padding: 15px 20px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s;
}

.login-form input:focus {
    outline: none;
    border-color: var(--maroon);
    box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
}

.remember-forgot {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.remember-forgot a {
    color: var(--maroon);
    text-decoration: none;
}

.remember-forgot a:hover {
    text-decoration: underline;
}

.login-btn {
    width: 100%;
    background: linear-gradient(135deg, var(--saffron), var(--gold));
    color: white;
    border: none;
    padding: 18px;
    border-radius: 12px;
    font-size: 1.2rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    margin-bottom: 25px;
}

.login-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(255, 107, 0, 0.3);
}

.divider {
    text-align: center;
    margin: 30px 0;
    position: relative;
    color: #999;
}

.divider::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: #eee;
}

.divider span {
    background: white;
    padding: 0 20px;
    position: relative;
}

.social-login {
    display: flex;
    gap: 15px;
    margin-bottom: 30px;
}

.social-btn {
    flex: 1;
    padding: 15px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
}

.social-btn:hover {
    transform: translateY(-2px);
    border-color: var(--maroon);
}

.register-link {
    text-align: center;
    color: #666;
}

.register-link a {
    color: var(--maroon);
    text-decoration: none;
    font-weight: 600;
}

.register-link a:hover {
    text-decoration: underline;
}

.back-home {
    text-align: center;
    margin-top: 25px;
}

.back-home a {
    color: #666;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.back-home a:hover {
    color: var(--maroon);
}
</style>
</head>

<body>

<div class="login-container">
    <div class="login-header">
        <div class="temple-logo">
            <h1>श्री त्र्यंबकेश्वर</h1>
            <p>Trimbakeshwar Jyotirlinga Temple</p>
        </div>
    </div>
    
    <div class="login-body">
        <div class="login-title">
            <h2>Devotee Login</h2>
            <p>Access your temple services account</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form class="login-form" method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required 
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                       placeholder="Enter your email">
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required 
                       placeholder="Enter your password">
            </div>
            
            <div class="remember-forgot">
                <label style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="remember">
                    <span>Remember me</span>
                </label>
                <a href="forgot_password.php">Forgot Password?</a>
            </div>
            
            <button type="submit" class="login-btn">
                <i class="fas fa-sign-in-alt"></i> Login to Account
            </button>
            
            <div class="divider">
                <span>Or continue with</span>
            </div>
            
            <div class="social-login">
               <button type="button" class="social-btn" onclick="window.location.href='google_login.php'">
    <i class="fab fa-google" style="color:#DB4437"></i> Google
</button>
                <button type="button" class="social-btn">
                    <i class="fab fa-facebook" style="color: #4267B2;"></i> Facebook
                </button>
            </div>
            
            <div class="register-link">
                Don't have an account? <a href="register.php">Register here</a>
            </div>
            
            <div class="back-home">
                <a href="index.php">
                    <i class="fas fa-arrow-left"></i> Back to Homepage
                </a>
            </div>
        </form>
    </div>
</div>

<script>
// Add floating effect to login button
const loginBtn = document.querySelector('.login-btn');
loginBtn.addEventListener('mouseenter', () => {
    loginBtn.style.transform = 'translateY(-3px)';
});

loginBtn.addEventListener('mouseleave', () => {
    loginBtn.style.transform = 'translateY(0)';
});

// Add om symbols in background
function createOmSymbols() {
    const body = document.body;
    for (let i = 0; i < 15; i++) {
        const om = document.createElement('div');
        om.textContent = 'ॐ';
        om.style.position = 'fixed';
        om.style.fontSize = (Math.random() * 20 + 15) + 'px';
        om.style.color = 'rgba(139, 0, 0, 0.05)';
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