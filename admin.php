<?php
/*************************************************
 * Trimbakeshwar Darshan - Admin Login
 * login.php
 * Uses existing admins table from database
 *************************************************/

session_start();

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

/* ---------- LOGIN PROCESSING ---------- */
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // Check if admin exists in database
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? AND is_active = 1");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    // Check password (you have plain text passwords in database like '1234567890')
    if ($admin && $password === $admin['password']) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_name'] = $admin['full_name'];
        $_SESSION['admin_role'] = $admin['role'];
        
        // Update last login
        $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?")->execute([$admin['id']]);
        
        // Redirect to dashboard
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Trimbakeshwar Temple - Admin Login</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #8b0000 0%, #b8860b 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.login-container {
    width: 100%;
    max-width: 400px;
    animation: fadeIn 0.6s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.login-card {
    background: white;
    border-radius: 15px;
    padding: 2.5rem;
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    position: relative;
    overflow: hidden;
}

.login-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #8b0000, #b8860b);
}

.temple-logo {
    text-align: center;
    margin-bottom: 2rem;
}

.om-symbol {
    font-size: 4rem;
    color: #8b0000;
    margin-bottom: 1rem;
    display: block;
}

h1 {
    color: #8b0000;
    text-align: center;
    font-size: 1.8rem;
    margin-bottom: 0.5rem;
    font-weight: 600;
}

.subtitle {
    color: #666;
    text-align: center;
    margin-bottom: 2rem;
    font-size: 0.9rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: #333;
    font-weight: 600;
    font-size: 0.9rem;
}

.form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s;
    background: #f8f9fa;
}

.form-control:focus {
    outline: none;
    border-color: #8b0000;
    background: white;
    box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
}

.btn-login {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(90deg, #8b0000, #b8860b);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    margin-top: 1rem;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(139, 0, 0, 0.3);
}

.btn-login:active {
    transform: translateY(0);
}

.error-message {
    background: #f8d7da;
    color: #721c24;
    padding: 0.75rem;
    border-radius: 8px;
    margin-bottom: 1rem;
    text-align: center;
    border: 1px solid #f5c6cb;
    animation: shake 0.5s;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

.login-footer {
    text-align: center;
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid #eee;
    color: #666;
    font-size: 0.85rem;
}

.credits {
    background: rgba(255,255,255,0.1);
    color: white;
    text-align: center;
    padding: 1rem;
    margin-top: 2rem;
    border-radius: 8px;
    backdrop-filter: blur(10px);
}

@media (max-width: 480px) {
    .login-card {
        padding: 2rem 1.5rem;
    }
    
    .om-symbol {
        font-size: 3rem;
    }
    
    h1 {
        font-size: 1.5rem;
    }
}
</style>
</head>
<body>
<div class="login-container">
    <div class="login-card">
        <div class="temple-logo">
            <div class="om-symbol">ॐ</div>
            <h1>Trimbakeshwar Temple</h1>
            <div class="subtitle">Admin Panel Login</div>
        </div>
        
        <?php if (!empty($error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="post" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" 
                       required placeholder="Enter username" autocomplete="username">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" 
                       required placeholder="Enter password" autocomplete="current-password">
            </div>
            
            <button type="submit" name="login" class="btn-login">
                Login to Dashboard
            </button>
        </form>
        
        
    </div>
    
    <div class="credits">
        <p>Shri Trimbakeshwar Temple Management System</p>
    </div>
</div>

<script>
// Form validation and enhancements
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const usernameInput = document.getElementById('username');
    const passwordInput = document.getElementById('password');
    
    // Auto-focus username field
    usernameInput.focus();
    
    // Form submission validation
    form.addEventListener('submit', function(e) {
        if (!usernameInput.value.trim() || !passwordInput.value.trim()) {
            e.preventDefault();
            alert('Please enter both username and password');
            return false;
        }
    });
    
    // Show/hide password toggle
    const togglePassword = document.createElement('span');
    togglePassword.innerHTML = '👁️';
    togglePassword.style.cssText = `
        position: absolute;
        right: 15px;
        top: 38px;
        cursor: pointer;
        opacity: 0.5;
    `;
    togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.innerHTML = type === 'password' ? '👁️' : '🙈';
    });
    
    // Add toggle to password field wrapper
    const passwordGroup = passwordInput.parentNode;
    passwordGroup.style.position = 'relative';
    passwordGroup.appendChild(togglePassword);
});
</script>
</body>
</html>