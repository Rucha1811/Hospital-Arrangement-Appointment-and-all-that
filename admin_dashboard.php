<?php
require_once 'config.php';
requireRole('admin');

$conn = getDBConnection();
$success = '';
$error = '';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $appointment_id = intval($_POST['appointment_id'] ?? 0);
    $status = sanitize($_POST['status'] ?? '');
    
    if ($appointment_id && $status) {
        $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        if ($stmt->execute([$status, $appointment_id])) {
            $success = 'Status updated successfully!';
        } else {
            $error = 'Failed to update status.';
        }
    }
}

// Handle case creation/update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_case'])) {
    $appointment_id = intval($_POST['appointment_id'] ?? 0);
    $diagnosis = sanitize($_POST['diagnosis'] ?? '');
    $prescription = sanitize($_POST['prescription'] ?? '');
    $follow_up_date = sanitize($_POST['follow_up_date'] ?? '');
    
    if (empty($appointment_id) || empty($diagnosis) || empty($prescription)) {
        $error = 'Please fill in diagnosis and prescription';
    } else {
        // Check if case exists
        $stmt = $conn->prepare("SELECT id FROM cases WHERE appointment_id = ?");
        $stmt->execute([$appointment_id]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            $stmt = $conn->prepare("UPDATE cases SET diagnosis = ?, prescription = ?, follow_up_date = ? WHERE appointment_id = ?");
            $stmt->execute([$diagnosis, $prescription, $follow_up_date ?: null, $appointment_id]);
        } else {
            $stmt = $conn->prepare("INSERT INTO cases (appointment_id, diagnosis, prescription, follow_up_date) VALUES (?, ?, ?, ?)");
            $stmt->execute([$appointment_id, $diagnosis, $prescription, $follow_up_date ?: null]);
        }
        
        // Update appointment status to Completed
        $stmt = $conn->prepare("UPDATE appointments SET status = 'Completed' WHERE id = ?");
        $stmt->execute([$appointment_id]);
        
        $success = 'Case file saved successfully!';
    }
}

// Get today's appointments
$today = date('Y-m-d');
$stmt = $conn->prepare("
    SELECT a.*, u.name as patient_name, u.email as patient_email, d.name as doctor_name, d.specialization,
           c.diagnosis, c.prescription, c.follow_up_date
    FROM appointments a
    JOIN users u ON a.user_id = u.id
    JOIN doctors d ON a.doctor_id = d.id
    LEFT JOIN cases c ON a.id = c.appointment_id
    WHERE DATE(a.appointment_date) = ?
    ORDER BY a.appointment_date ASC
");
$stmt->execute([$today]);
$today_appointments = $stmt->fetchAll();

// Get all appointments
$stmt = $conn->prepare("
    SELECT a.*, u.name as patient_name, u.email as patient_email, d.name as doctor_name, d.specialization,
           c.diagnosis, c.prescription, c.follow_up_date
    FROM appointments a
    JOIN users u ON a.user_id = u.id
    JOIN doctors d ON a.doctor_id = d.id
    LEFT JOIN cases c ON a.id = c.appointment_id
    ORDER BY a.appointment_date DESC
    LIMIT 50
");
$stmt->execute();
$all_appointments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Hospital System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <div class="dashboard-header">
            <h1>Admin Dashboard</h1>
            <p>Manage appointments and patient records</p>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="dashboard-tabs">
            <a href="admin_dashboard.php" class="tab active">Today's Appointments</a>
            <a href="reports.php" class="tab">Analytical Reports</a>
        </div>
        
        <!-- Today's Appointments -->
        <div class="card">
            <h2>📅 Today's Appointments (<?php echo date('F j, Y'); ?>)</h2>
            <?php if (empty($today_appointments)): ?>
                <p class="text-muted">No appointments scheduled for today.</p>
            <?php else: ?>
                <div class="appointments-list">
                    <?php foreach ($today_appointments as $apt): ?>
                        <div class="appointment-item admin-view">
                            <div class="appointment-header">
                                <div>
                                    <h3><?php echo htmlspecialchars($apt['patient_name']); ?></h3>
                                    <p class="text-muted"><?php echo htmlspecialchars($apt['patient_email']); ?></p>
                                </div>
                                <span class="status-badge status-<?php echo strtolower($apt['status']); ?>">
                                    <?php echo $apt['status']; ?>
                                </span>
                            </div>
                            
                            <div class="appointment-details">
                                <p><strong>Doctor:</strong> <?php echo htmlspecialchars($apt['doctor_name']); ?> (<?php echo htmlspecialchars($apt['specialization']); ?>)</p>
                                <p><strong>Time:</strong> <?php echo date('g:i A', strtotime($apt['appointment_date'])); ?></p>
                                <?php if ($apt['issue_description']): ?>
                                    <p><strong>Issue:</strong> <?php echo htmlspecialchars($apt['issue_description']); ?></p>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Status Update Form -->
                            <form method="POST" action="admin_dashboard.php" class="inline-form">
                                <input type="hidden" name="appointment_id" value="<?php echo $apt['id']; ?>">
                                <div class="form-group-inline">
                                    <select name="status" class="status-select">
                                        <option value="Pending" <?php echo $apt['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="Approved" <?php echo $apt['status'] === 'Approved' ? 'selected' : ''; ?>>Approved</option>
                                        <option value="Completed" <?php echo $apt['status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                        <option value="Cancelled" <?php echo $apt['status'] === 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-sm">Update Status</button>
                                </div>
                            </form>
                            
                            <!-- Case File Form -->
                            <div class="case-form-section">
                                <h4>Medical Case File</h4>
                                <form method="POST" action="admin_dashboard.php" class="case-form">
                                    <input type="hidden" name="appointment_id" value="<?php echo $apt['id']; ?>">
                                    
                                    <div class="form-group">
                                        <label for="diagnosis_<?php echo $apt['id']; ?>">Diagnosis</label>
                                        <textarea id="diagnosis_<?php echo $apt['id']; ?>" name="diagnosis" rows="2" required><?php echo htmlspecialchars($apt['diagnosis'] ?? ''); ?></textarea>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="prescription_<?php echo $apt['id']; ?>">Prescription</label>
                                        <textarea id="prescription_<?php echo $apt['id']; ?>" name="prescription" rows="2" required><?php echo htmlspecialchars($apt['prescription'] ?? ''); ?></textarea>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="follow_up_<?php echo $apt['id']; ?>">Follow-up Date (Optional)</label>
                                        <input type="date" id="follow_up_<?php echo $apt['id']; ?>" name="follow_up_date" value="<?php echo $apt['follow_up_date'] ? date('Y-m-d', strtotime($apt['follow_up_date'])) : ''; ?>">
                                    </div>
                                    
                                    <button type="submit" name="save_case" class="btn btn-primary btn-sm">Save Case File</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- All Appointments -->
        <div class="card">
            <h2>📋 All Recent Appointments</h2>
            <div class="appointments-list">
                <?php foreach ($all_appointments as $apt): ?>
                    <div class="appointment-item admin-view compact">
                        <div class="appointment-header">
                            <div>
                                <h3><?php echo htmlspecialchars($apt['patient_name']); ?></h3>
                                <p class="text-muted"><?php echo htmlspecialchars($apt['doctor_name']); ?> - <?php echo date('M j, Y g:i A', strtotime($apt['appointment_date'])); ?></p>
                            </div>
                            <span class="status-badge status-<?php echo strtolower($apt['status']); ?>">
                                <?php echo $apt['status']; ?>
                            </span>
                        </div>
                        <?php if ($apt['diagnosis']): ?>
                            <p class="text-muted"><strong>Case:</strong> <?php echo htmlspecialchars(substr($apt['diagnosis'], 0, 100)); ?>...</p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>

