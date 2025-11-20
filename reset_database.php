<?php
/**
 * Complete Database Reset and Setup
 * This will recreate the database and users with working credentials
 * Access: http://localhost/exam1/reset_database.php
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'hospital_system');

echo "<!DOCTYPE html><html><head><title>Database Reset</title>";
echo "<style>body{font-family:Arial;padding:20px;background:#f5f5f5;} .success{color:green;} .error{color:red;} .info{color:blue;}</style>";
echo "</head><body>";
echo "<h1>🔄 Database Reset & Setup</h1>";

try {
    // Connect without database first
    $conn = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Drop and create database
    echo "<h2>Step 1: Creating Database</h2>";
    try {
        $conn->exec("DROP DATABASE IF EXISTS " . DB_NAME);
        echo "<p class='success'>✅ Old database dropped</p>";
    } catch (PDOException $e) {
        echo "<p class='info'>ℹ️ No existing database to drop</p>";
    }
    
    $conn->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p class='success'>✅ Database created</p>";
    
    // Use the database
    $conn->exec("USE " . DB_NAME);
    
    // Create tables
    echo "<h2>Step 2: Creating Tables</h2>";
    
    $conn->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        role ENUM('patient', 'admin', 'doctor') NOT NULL DEFAULT 'patient',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "<p class='success'>✅ Users table created</p>";
    
    $conn->exec("CREATE TABLE IF NOT EXISTS doctors (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        specialization VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "<p class='success'>✅ Doctors table created</p>";
    
    $conn->exec("CREATE TABLE IF NOT EXISTS appointments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        doctor_id INT NOT NULL,
        appointment_date DATETIME NOT NULL,
        issue_description TEXT,
        status ENUM('Pending', 'Approved', 'Completed', 'Cancelled') DEFAULT 'Pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
        UNIQUE KEY unique_appointment (doctor_id, appointment_date)
    )");
    echo "<p class='success'>✅ Appointments table created</p>";
    
    $conn->exec("CREATE TABLE IF NOT EXISTS cases (
        id INT AUTO_INCREMENT PRIMARY KEY,
        appointment_id INT NOT NULL,
        diagnosis TEXT NOT NULL,
        prescription TEXT NOT NULL,
        follow_up_date DATE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
    )");
    echo "<p class='success'>✅ Cases table created</p>";
    
    // Insert doctors
    echo "<h2>Step 3: Adding Doctors</h2>";
    $doctors = [
        ['Dr. Sarah Johnson', 'Cardiology'],
        ['Dr. Michael Chen', 'Pediatrics'],
        ['Dr. Emily Rodriguez', 'Dermatology'],
        ['Dr. James Wilson', 'Orthopedics'],
        ['Dr. Lisa Anderson', 'Neurology']
    ];
    
    $stmt = $conn->prepare("INSERT INTO doctors (name, specialization) VALUES (?, ?)");
    foreach ($doctors as $doctor) {
        $stmt->execute($doctor);
    }
    echo "<p class='success'>✅ " . count($doctors) . " doctors added</p>";
    
    // Create users with fresh password hashes
    echo "<h2>Step 4: Creating Users</h2>";
    
    // Generate fresh password hashes
    $admin_password = 'admin123';
    $patient_password = 'patient123';
    
    $admin_hash = password_hash($admin_password, PASSWORD_DEFAULT);
    $patient_hash = password_hash($patient_password, PASSWORD_DEFAULT);
    
    // Insert admin
    $stmt = $conn->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(['Admin User', 'admin@hospital.com', $admin_hash, 'admin']);
    echo "<p class='success'>✅ Admin user created</p>";
    echo "<p class='info'>   Email: admin@hospital.com</p>";
    echo "<p class='info'>   Password: admin123</p>";
    
    // Verify admin password
    $verify_admin = password_verify($admin_password, $admin_hash);
    echo "<p class='" . ($verify_admin ? 'success' : 'error') . "'>   " . ($verify_admin ? '✅' : '❌') . " Password verification: " . ($verify_admin ? 'PASSED' : 'FAILED') . "</p>";
    
    // Insert patient
    $stmt->execute(['John Doe', 'patient@example.com', $patient_hash, 'patient']);
    echo "<p class='success'>✅ Patient user created</p>";
    echo "<p class='info'>   Email: patient@example.com</p>";
    echo "<p class='info'>   Password: patient123</p>";
    
    // Verify patient password
    $verify_patient = password_verify($patient_password, $patient_hash);
    echo "<p class='" . ($verify_patient ? 'success' : 'error') . "'>   " . ($verify_patient ? '✅' : '❌') . " Password verification: " . ($verify_patient ? 'PASSED' : 'FAILED') . "</p>";
    
    // Final verification
    echo "<h2>Step 5: Final Verification</h2>";
    
    $stmt = $conn->prepare("SELECT email, password_hash, role FROM users WHERE email IN (?, ?)");
    $stmt->execute(['admin@hospital.com', 'patient@example.com']);
    $users = $stmt->fetchAll();
    
    foreach ($users as $user) {
        $test_pass = ($user['email'] === 'admin@hospital.com') ? 'admin123' : 'patient123';
        $verified = password_verify($test_pass, $user['password_hash']);
        
        echo "<p class='" . ($verified ? 'success' : 'error') . "'>";
        echo ($verified ? '✅' : '❌') . " " . htmlspecialchars($user['email']) . " - " . ($verified ? 'VERIFIED' : 'FAILED');
        echo "</p>";
    }
    
    echo "<hr>";
    echo "<h2>✅ Setup Complete!</h2>";
    echo "<p><strong>You can now login with:</strong></p>";
    echo "<ul>";
    echo "<li><strong>Admin:</strong> admin@hospital.com / admin123</li>";
    echo "<li><strong>Patient:</strong> patient@example.com / patient123</li>";
    echo "</ul>";
    echo "<p><a href='login.php' style='background:#0066cc;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;display:inline-block;margin-top:20px;'>Go to Login Page →</a></p>";
    
} catch (PDOException $e) {
    echo "<p class='error'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Make sure:</p>";
    echo "<ul>";
    echo "<li>XAMPP MySQL is running</li>";
    echo "<li>Database credentials in config.php are correct</li>";
    echo "</ul>";
}

echo "</body></html>";
?>

