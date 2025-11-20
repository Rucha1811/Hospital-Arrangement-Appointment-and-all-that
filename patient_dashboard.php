<?php
require_once 'config.php';
requireRole('patient');

$conn = getDBConnection();
$success = '';
$error = '';

// Handle appointment booking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_appointment'])) {
    $doctor_id = intval($_POST['doctor_id'] ?? 0);
    $appointment_date = sanitize($_POST['appointment_date'] ?? '');
    $appointment_time = sanitize($_POST['appointment_time'] ?? '');
    $issue_description = sanitize($_POST['issue_description'] ?? '');
    
    if (empty($doctor_id) || empty($appointment_date) || empty($appointment_time)) {
        $error = 'Please fill in all required fields';
    } else {
        $datetime = $appointment_date . ' ' . $appointment_time . ':00';
        
        // Check for double booking
        $stmt = $conn->prepare("SELECT id FROM appointments WHERE doctor_id = ? AND appointment_date = ?");
        $stmt->execute([$doctor_id, $datetime]);
        
        if ($stmt->fetch()) {
            $error = 'This time slot is already booked. Please choose another time.';
        } else {
            $stmt = $conn->prepare("INSERT INTO appointments (user_id, doctor_id, appointment_date, issue_description, status) VALUES (?, ?, ?, ?, 'Pending')");
            if ($stmt->execute([$_SESSION['user_id'], $doctor_id, $datetime, $issue_description])) {
                $success = 'Appointment booked successfully!';
            } else {
                $error = 'Failed to book appointment. Please try again.';
            }
        }
    }
}

// Get user's appointments
$stmt = $conn->prepare("
    SELECT a.*, d.name as doctor_name, d.specialization, c.diagnosis, c.prescription, c.follow_up_date
    FROM appointments a
    JOIN doctors d ON a.doctor_id = d.id
    LEFT JOIN cases c ON a.id = c.appointment_id
    WHERE a.user_id = ?
    ORDER BY a.appointment_date DESC
");
$stmt->execute([$_SESSION['user_id']]);
$appointments = $stmt->fetchAll();

// Get all doctors
$stmt = $conn->prepare("SELECT * FROM doctors ORDER BY name");
$stmt->execute();
$doctors = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - Hospital System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <div class="dashboard-header">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
            <p>Manage your appointments and view your medical records</p>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="dashboard-grid">
            <!-- Book Appointment Section -->
            <div class="card">
                <h2>📅 Book New Appointment</h2>
                <form method="POST" action="patient_dashboard.php" class="appointment-form">
                    <div class="form-group">
                        <label for="doctor_id">Select Doctor</label>
                        <select id="doctor_id" name="doctor_id" required>
                            <option value="">Choose a doctor...</option>
                            <?php foreach ($doctors as $doctor): ?>
                                <option value="<?php echo $doctor['id']; ?>">
                                    <?php echo htmlspecialchars($doctor['name']); ?> - <?php echo htmlspecialchars($doctor['specialization']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="appointment_date">Date</label>
                            <input type="date" id="appointment_date" name="appointment_date" required min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="appointment_time">Time</label>
                            <input type="time" id="appointment_time" name="appointment_time" required min="09:00" max="17:00">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="issue_description">Issue Description</label>
                        <textarea id="issue_description" name="issue_description" rows="3" placeholder="Describe your symptoms or reason for visit..."></textarea>
                    </div>
                    
                    <button type="submit" name="book_appointment" class="btn btn-primary">Book Appointment</button>
                </form>
            </div>
            
            <!-- My Appointments Section -->
            <div class="card">
                <h2>📋 My Appointments</h2>
                <?php if (empty($appointments)): ?>
                    <p class="text-muted">No appointments yet. Book your first appointment above!</p>
                <?php else: ?>
                    <div class="appointments-list">
                        <?php foreach ($appointments as $apt): ?>
                            <div class="appointment-item">
                                <div class="appointment-header">
                                    <h3><?php echo htmlspecialchars($apt['doctor_name']); ?></h3>
                                    <span class="status-badge status-<?php echo strtolower($apt['status']); ?>">
                                        <?php echo $apt['status']; ?>
                                    </span>
                                </div>
                                <p class="specialization"><?php echo htmlspecialchars($apt['specialization']); ?></p>
                                <p class="appointment-date">
                                    <strong>Date:</strong> <?php echo date('F j, Y g:i A', strtotime($apt['appointment_date'])); ?>
                                </p>
                                <?php if ($apt['issue_description']): ?>
                                    <p><strong>Issue:</strong> <?php echo htmlspecialchars($apt['issue_description']); ?></p>
                                <?php endif; ?>
                                
                                <?php if ($apt['diagnosis']): ?>
                                    <div class="case-info">
                                        <h4>Medical Record:</h4>
                                        <p><strong>Diagnosis:</strong> <?php echo htmlspecialchars($apt['diagnosis']); ?></p>
                                        <p><strong>Prescription:</strong> <?php echo htmlspecialchars($apt['prescription']); ?></p>
                                        <?php if ($apt['follow_up_date']): ?>
                                            <p><strong>Follow-up:</strong> <?php echo date('F j, Y', strtotime($apt['follow_up_date'])); ?></p>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
</body>
</html>

