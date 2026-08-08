<?php

require_once "db.php";

$departments = [
    "General Medicine",
    "Pediatrics",
    "Cardiology",
    "Dermatology",
    "Gynecology",
    "Ophthalmology",
    "Emergency"
];

$doctors = [
    "Dr. Justin Murenzi",
    "Dr. Alice Tomorrow",
    "Dr. KLEIN christ",
    "Dr. LEO MESSI",
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Appointment | Hospital Appointment System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <div class="brand">
                <h1> Hospital</h1>
                <p>Appointment Management System</p>
            </div>
            <div class="student-badge">
                <div><strong><?php echo STUDENT_NAME; ?></strong></div>
                <div>Reg No: <?php echo STUDENT_REG; ?></div>
            </div>
        </div>
    </header>

    <nav>
        <div class="nav-inner">
            <a href="index.php">Home</a>
            <a href="add_appointment.php" class="active">Add Appointment</a>
            <a href="view_appointments.php">View Appointments</a>
        </div>
    </nav>

    <main class="container">
        <h1 class="page-title">Add Appointment</h1>
        <p class="page-subtitle">Fill in the form below to register a new hospital appointment. Status will be saved as Pending.</p>

        <div class="panel">
            <form action="save_appointment.php" method="POST" autocomplete="off">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="patient_name">Patient Full Name <span class="required">*</span></label>
                        <input type="text" id="patient_name" name="patient_name" required placeholder="Enter patient full name">
                    </div>

                    <div class="form-group">
                        <label for="phone_number">Phone Number <span class="required">*</span></label>
                        <input type="tel" id="phone_number" name="phone_number" required placeholder="e.g. 078XXXXXXX">
                    </div>

                    <div class="form-group">
                        <label>Gender <span class="required">*</span></label>
                        <div class="radio-group">
                            <label><input type="radio" name="gender" value="Male" required> Male</label>
                            <label><input type="radio" name="gender" value="Female"> Female</label>
                            <label><input type="radio" name="gender" value="Other"> Other</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="age">Age <span class="required">*</span></label>
                        <input type="number" id="age" name="age" min="0" max="150" required placeholder="Enter age">
                    </div>

                    <div class="form-group">
                        <label for="department">Department <span class="required">*</span></label>
                        <select id="department" name="department" required>
                            <option value="">-- Select Department --</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?php echo htmlspecialchars($dept); ?>">
                                    <?php echo htmlspecialchars($dept); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="doctor_name">Doctor Name <span class="required">*</span></label>
                        <input type="text" id="doctor_name" name="doctor_name" list="doctor_list" required placeholder="Select or type doctor name">
                        <datalist id="doctor_list">
                            <?php foreach ($doctors as $doc): ?>
                                <option value="<?php echo htmlspecialchars($doc); ?>">
                            <?php endforeach; ?>
                        </datalist>
                    </div>

                    <div class="form-group">
                        <label for="appointment_date">Appointment Date <span class="required">*</span></label>
                        <input type="date" id="appointment_date" name="appointment_date" required>
                    </div>

                    <div class="form-group">
                        <label for="appointment_time">Appointment Time <span class="required">*</span></label>
                        <input type="time" id="appointment_time" name="appointment_time" required>
                    </div>

                    <div class="form-group full">
                        <label for="symptoms">Symptoms / Reason for Visit <span class="required">*</span></label>
                        <textarea id="symptoms" name="symptoms" required placeholder="Describe symptoms or reason for visit"></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save Appointment</button>
                    <a href="view_appointments.php" class="btn btn-secondary">View Appointments</a>
                </div>
            </form>
        </div>
    </main>

    <footer class="site-footer">
        &copy; <?php echo date("Y"); ?> Lendzondo Hospital &mdash;
        Student: <strong><?php echo STUDENT_NAME; ?></strong> |
        Registration No: <strong><?php echo STUDENT_REG; ?></strong>
    </footer>
</body>
</html>
