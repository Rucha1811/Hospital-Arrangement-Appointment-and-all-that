<?php
/**
 * Test Login Credentials
 * This script helps debug login issues
 */

require_once 'config.php';

echo "<h2>Testing Login Credentials</h2>";

try {
    $conn = getDBConnection();
    
    // Test admin credentials
    echo "<h3>Testing Admin Credentials:</h3>";
    $stmt = $conn->prepare("SELECT id, name, email, password_hash, role FROM users WHERE email = 'admin@hospital.com'");
    $stmt->execute();
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "<p>✅ Admin user found in database</p>";
        echo "<p>Name: " . htmlspecialchars($admin['name']) . "</p>";
        echo "<p>Email: " . htmlspecialchars($admin['email']) . "</p>";
        echo "<p>Role: " . htmlspecialchars($admin['role']) . "</p>";
        
        $test_password = 'admin123';
        $verified = password_verify($test_password, $admin['password_hash']);
        
        if ($verified) {
            echo "<p style='color: green;'>✅ Password 'admin123' VERIFIED successfully!</p>";
        } else {
            echo "<p style='color: red;'>❌ Password 'admin123' verification FAILED</p>";
            echo "<p>Hash in DB: " . substr($admin['password_hash'], 0, 30) . "...</p>";
            echo "<p><a href='setup_users.php'>Click here to reset the password</a></p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Admin user NOT found in database</p>";
        echo "<p><a href='setup_users.php'>Click here to create the user</a></p>";
    }
    
    echo "<hr>";
    
    // Test patient credentials
    echo "<h3>Testing Patient Credentials:</h3>";
    $stmt = $conn->prepare("SELECT id, name, email, password_hash, role FROM users WHERE email = 'patient@example.com'");
    $stmt->execute();
    $patient = $stmt->fetch();
    
    if ($patient) {
        echo "<p>✅ Patient user found in database</p>";
        echo "<p>Name: " . htmlspecialchars($patient['name']) . "</p>";
        echo "<p>Email: " . htmlspecialchars($patient['email']) . "</p>";
        echo "<p>Role: " . htmlspecialchars($patient['role']) . "</p>";
        
        $test_password = 'patient123';
        $verified = password_verify($test_password, $patient['password_hash']);
        
        if ($verified) {
            echo "<p style='color: green;'>✅ Password 'patient123' VERIFIED successfully!</p>";
        } else {
            echo "<p style='color: red;'>❌ Password 'patient123' verification FAILED</p>";
            echo "<p>Hash in DB: " . substr($patient['password_hash'], 0, 30) . "...</p>";
            echo "<p><a href='setup_users.php'>Click here to reset the password</a></p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Patient user NOT found in database</p>";
        echo "<p><a href='setup_users.php'>Click here to create the user</a></p>";
    }
    
    echo "<hr>";
    echo "<p><strong>Next Steps:</strong></p>";
    echo "<ul>";
    echo "<li>If passwords failed, <a href='setup_users.php'>run the setup script</a></li>";
    echo "<li>If users don't exist, make sure you've imported database.sql</li>";
    echo "<li><a href='login.php'>Try logging in</a></li>";
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Database Error: " . $e->getMessage() . "</p>";
    echo "<p>Make sure:</p>";
    echo "<ul>";
    echo "<li>MySQL is running in XAMPP</li>";
    echo "<li>Database 'hospital_system' exists</li>";
    echo "<li>config.php has correct database credentials</li>";
    echo "</ul>";
}
?>

