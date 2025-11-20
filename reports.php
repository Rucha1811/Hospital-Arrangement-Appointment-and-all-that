<?php
require_once 'config.php';
requireRole('admin');

$conn = getDBConnection();

// Get appointments per doctor
$stmt = $conn->prepare("
    SELECT d.id, d.name, d.specialization, COUNT(a.id) as appointment_count,
           COUNT(CASE WHEN c.id IS NOT NULL THEN 1 END) as case_count
    FROM doctors d
    LEFT JOIN appointments a ON d.id = a.doctor_id
    LEFT JOIN cases c ON a.id = c.appointment_id AND c.follow_up_date IS NOT NULL
    GROUP BY d.id, d.name, d.specialization
    ORDER BY appointment_count DESC
");
$stmt->execute();
$doctor_stats = $stmt->fetchAll();

// Mark doctors with more than 30 active cases as "High Demand"
foreach ($doctor_stats as &$doctor) {
    $doctor['high_demand'] = $doctor['case_count'] > 30;
}

// Get most frequent medical issues
$stmt = $conn->prepare("
    SELECT issue_description, COUNT(*) as frequency
    FROM appointments
    WHERE issue_description IS NOT NULL AND issue_description != ''
    GROUP BY issue_description
    ORDER BY frequency DESC
    LIMIT 10
");
$stmt->execute();
$frequent_issues = $stmt->fetchAll();

// Get pending follow-up cases
$stmt = $conn->prepare("
    SELECT c.*, a.appointment_date, u.name as patient_name, d.name as doctor_name, d.specialization
    FROM cases c
    JOIN appointments a ON c.appointment_id = a.id
    JOIN users u ON a.user_id = u.id
    JOIN doctors d ON a.doctor_id = d.id
    WHERE c.follow_up_date IS NOT NULL
    AND c.follow_up_date >= CURDATE()
    ORDER BY c.follow_up_date ASC
");
$stmt->execute();
$pending_followups = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytical Reports - Hospital System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <div class="dashboard-header">
            <h1>📊 Analytical Reports</h1>
            <p>Hospital statistics and insights</p>
        </div>
        
        <div class="dashboard-tabs">
            <a href="admin_dashboard.php" class="tab">Today's Appointments</a>
            <a href="reports.php" class="tab active">Analytical Reports</a>
        </div>
        
        <!-- Appointments per Doctor -->
        <div class="card">
            <h2>👨‍⚕️ Appointments per Doctor</h2>
            <div class="stats-grid">
                <?php foreach ($doctor_stats as $doctor): ?>
                    <div class="stat-card <?php echo $doctor['high_demand'] ? 'high-demand' : ''; ?>">
                        <div class="stat-header">
                            <h3><?php echo htmlspecialchars($doctor['name']); ?></h3>
                            <?php if ($doctor['high_demand']): ?>
                                <span class="badge badge-warning">High Demand</span>
                            <?php endif; ?>
                        </div>
                        <p class="specialization"><?php echo htmlspecialchars($doctor['specialization']); ?></p>
                        <div class="stat-numbers">
                            <div class="stat-item">
                                <span class="stat-label">Total Appointments</span>
                                <span class="stat-value"><?php echo $doctor['appointment_count']; ?></span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-label">Active Cases</span>
                                <span class="stat-value"><?php echo $doctor['case_count']; ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Most Frequent Medical Issues -->
        <div class="card">
            <h2>🏥 Most Frequent Medical Issues</h2>
            <?php if (empty($frequent_issues)): ?>
                <p class="text-muted">No issue descriptions recorded yet.</p>
            <?php else: ?>
                <div class="issues-list">
                    <?php foreach ($frequent_issues as $index => $issue): ?>
                        <div class="issue-item">
                            <div class="issue-rank">#<?php echo $index + 1; ?></div>
                            <div class="issue-content">
                                <p class="issue-description"><?php echo htmlspecialchars($issue['issue_description']); ?></p>
                                <p class="issue-frequency">Occurrences: <strong><?php echo $issue['frequency']; ?></strong></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Pending Follow-up Cases -->
        <div class="card">
            <h2>📅 Pending Follow-up Cases</h2>
            <?php if (empty($pending_followups)): ?>
                <p class="text-muted">No pending follow-up cases.</p>
            <?php else: ?>
                <div class="followups-list">
                    <?php foreach ($pending_followups as $followup): ?>
                        <div class="followup-item">
                            <div class="followup-header">
                                <h3><?php echo htmlspecialchars($followup['patient_name']); ?></h3>
                                <span class="followup-date"><?php echo date('F j, Y', strtotime($followup['follow_up_date'])); ?></span>
                            </div>
                            <p><strong>Doctor:</strong> <?php echo htmlspecialchars($followup['doctor_name']); ?> (<?php echo htmlspecialchars($followup['specialization']); ?>)</p>
                            <p><strong>Original Appointment:</strong> <?php echo date('F j, Y', strtotime($followup['appointment_date'])); ?></p>
                            <p><strong>Diagnosis:</strong> <?php echo htmlspecialchars($followup['diagnosis']); ?></p>
                            <p><strong>Prescription:</strong> <?php echo htmlspecialchars($followup['prescription']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>

