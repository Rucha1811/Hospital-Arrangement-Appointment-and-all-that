<?php
require_once 'config.php';

// Redirect logged in users to their dashboard
if (isLoggedIn()) {
    if (hasRole('patient')) {
        header('Location: patient_dashboard.php');
    } else {
        header('Location: admin_dashboard.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Appointment System - Home</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="home-page">
    <?php include 'header.php'; ?>
    
    <div class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">Welcome to Hospital System</h1>
            <p class="hero-subtitle">Your trusted healthcare management platform</p>
            <p class="hero-description">Schedule appointments, manage your medical records, and access quality healthcare services all in one place.</p>
            
            <div class="hero-buttons">
                <a href="register.php" class="btn btn-primary btn-large">Get Started</a>
                <a href="login.php" class="btn btn-secondary btn-large">Login</a>
            </div>
        </div>
    </div>
    
    <div class="features-section">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📅</div>
                    <h3>Easy Appointment Booking</h3>
                    <p>Schedule appointments with your preferred doctor at your convenience. Real-time availability and instant confirmation.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">📋</div>
                    <h3>Digital Medical Records</h3>
                    <p>Access your complete medical history, diagnoses, and prescriptions securely online. Your health data at your fingertips.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">👨‍⚕️</div>
                    <h3>Expert Medical Care</h3>
                    <p>Connect with qualified specialists across various medical fields. Quality healthcare when you need it most.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Secure & Confidential</h3>
                    <p>Your medical information is protected with industry-standard security measures. Privacy is our priority.</p>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>

