<?php
session_start();
require_once __DIR__ . '/config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: user_dashboard.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string(trim($_POST['name']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $phone = $conn->real_escape_string(trim($_POST['phone']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        // Check if email exists
        $check_sql = "SELECT id FROM users WHERE email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $error = "Email address is already registered.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user'; // default role

            // Insert new user
            $insert_sql = "INSERT INTO users (name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("sssss", $name, $email, $phone, $hashed_password, $role);
            
            if ($insert_stmt->execute()) {
                // Auto login
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['user_name'] = $name;
                $_SESSION['role'] = $role;
                
                header("Location: user_dashboard.php");
                exit;
            } else {
                $error = "Something went wrong. Please try again later.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Trimbakeshwar Temple</title>
    <link rel="stylesheet" href="assets/css/modern-ui.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .auth-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 40px 20px;
            background: radial-gradient(circle at top left, rgba(255, 107, 0, 0.15), transparent 40%),
                        radial-gradient(circle at bottom right, rgba(255, 107, 0, 0.1), transparent 40%),
                        var(--bg-dark);
        }
        .auth-card {
            width: 100%;
            max-width: 500px;
            padding: 40px;
        }
        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .auth-logo {
            font-size: 3rem;
            color: var(--primary-orange);
            margin-bottom: 10px;
        }
        .error-msg {
            background: rgba(255, 61, 0, 0.1);
            color: var(--error);
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            border: 1px solid rgba(255, 61, 0, 0.2);
        }
        .auth-footer {
            margin-top: 25px;
            text-align: center;
            font-size: 0.95rem;
            color: var(--text-secondary);
        }
        .auth-footer a {
            color: var(--primary-orange);
            text-decoration: none;
            font-weight: 500;
        }
        .auth-footer a:hover {
            text-decoration: underline;
        }
        .form-row {
            display: flex;
            gap: 15px;
        }
        .form-row .form-group {
            flex: 1;
        }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="glass-panel auth-card animate-fade-in">
        <div class="auth-header">
            <i class="fa-solid fa-om auth-logo"></i>
            <h2 class="text-gradient">Begin Your Journey</h2>
            <p style="color: var(--text-secondary); margin-top: 5px;">Create an account to book your visit</p>
        </div>

        <?php if(!empty($error)): ?>
            <div class="error-msg">
                <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label" for="name">Full Name *</label>
                <div style="position: relative;">
                    <i class="fa-regular fa-user" style="position: absolute; left: 16px; top: 16px; color: var(--text-muted);"></i>
                    <input type="text" id="name" name="name" class="form-control" placeholder="John Doe" style="padding-left: 45px;" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address *</label>
                <div style="position: relative;">
                    <i class="fa-regular fa-envelope" style="position: absolute; left: 16px; top: 16px; color: var(--text-muted);"></i>
                    <input type="email" id="email" name="email" class="form-control" placeholder="you@example.com" style="padding-left: 45px;" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="phone">Phone Number</label>
                <div style="position: relative;">
                    <i class="fa-solid fa-phone" style="position: absolute; left: 16px; top: 16px; color: var(--text-muted);"></i>
                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="+91 99999 99999" style="padding-left: 45px;" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="password">Password *</label>
                    <div style="position: relative;">
                        <i class="fa-solid fa-lock" style="position: absolute; left: 16px; top: 16px; color: var(--text-muted);"></i>
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" style="padding-left: 45px;" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirm_password">Confirm *</label>
                    <div style="position: relative;">
                        <i class="fa-solid fa-check" style="position: absolute; left: 16px; top: 16px; color: var(--text-muted);"></i>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="••••••••" style="padding-left: 45px;" required>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
                Create Account
            </button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="login.php">Sign In Options</a><br>
            <a href="index.php" style="display: inline-block; margin-top: 15px; color: var(--text-muted);"><i class="fa-solid fa-arrow-left"></i> Back to Home</a>
        </div>
    </div>
</div>

</body>
</html>
