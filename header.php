<header class="main-header">
    <div class="header-container">
        <div class="logo">
            <h1>🏥 Hospital System</h1>
        </div>
        <nav class="main-nav">
            <?php if (isLoggedIn()): ?>
                <?php if (hasRole('patient')): ?>
                    <a href="patient_dashboard.php">Dashboard</a>
                <?php elseif (hasRole('admin')): ?>
                    <a href="admin_dashboard.php">Dashboard</a>
                    <a href="reports.php">Reports</a>
                <?php endif; ?>
                <a href="logout.php">Logout</a>
                <span class="user-info">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

