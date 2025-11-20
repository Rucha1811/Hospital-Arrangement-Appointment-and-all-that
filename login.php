<?php
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        try {
            $conn = getDBConnection();
            
            // Use exact email match (case-insensitive)
            $stmt = $conn->prepare("SELECT id, name, email, password_hash, role FROM users WHERE LOWER(email) = LOWER(?)");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user) {
                // Verify password
                if (password_verify($password, $user['password_hash'])) {
                    // Regenerate session ID for security
                    session_regenerate_id(true);
                    
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];
                    
                    // Redirect based on role
                    if ($user['role'] === 'patient') {
                        redirect('patient_dashboard.php');
                    } elseif ($user['role'] === 'admin' || $user['role'] === 'doctor') {
                        redirect('admin_dashboard.php');
                    } else {
                        redirect('index.php');
                    }
                } else {
                    $error = 'Invalid password. Please check your password and try again.';
                }
            } else {
                $error = 'Email not found. Please check your email address.';
            }
        } catch (PDOException $e) {
            $error = 'Database error. Please contact administrator or run reset_database.php';
        }
    }
}

// Redirect if already logged in
if (isLoggedIn()) {
    if (hasRole('patient')) {
        redirect('patient_dashboard.php');
    } else {
        redirect('admin_dashboard.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hospital System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <div class="hospital-logo">
                <h1>🏥 Hospital System</h1>
                <p>Secure Medical Portal</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="login.php" class="login-form">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required autocomplete="email">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
            
            <div class="login-footer">
                <p>Demo Credentials:</p>
                <p><strong>Admin:</strong> admin@hospital.com / admin123</p>
                <p><strong>Patient:</strong> patient@example.com / patient123</p>
                <hr style="margin: 15px 0; border: none; border-top: 1px solid #e0e0e0;">
                <p style="font-size: 0.85rem; color: #666;">
                    <strong>Having trouble?</strong><br>
                    <a href="reset_database.php" style="color: #0066cc;">Click here to reset database</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>

