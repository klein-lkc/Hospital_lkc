<?php

require_once "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Hospital Appointment System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <div class="brand">
                <h1>Hospital</h1>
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
            <a href="index.php" class="active">Home</a>
            <a href="add_appointment.php">Add Appointment</a>
            <a href="view_appointments.php">View Appointments</a>
        </div>
    </nav>

    <main class="container">
        <div class="welcome-banner">
            <h2 class="page-title">Welcome</h2>
            <p class="page-subtitle" style="margin-bottom: 0;">
                Register new patient appointments, view records, and update appointment status.
            </p>
        </div>

        <div class="home-grid">
            <a class="home-card" href="add_appointment.php">
                <h2>Add Appointment</h2>
                <p>Register a new hospital appointment for a patient with date, time, and department.</p>
            </a>
            <a class="home-card" href="view_appointments.php">
                <h2>View Appointments</h2>
                <p>See all saved appointments, filter by department, and update status.</p>
            </a>
        </div>
    </main>

    <footer class="site-footer">
        &copy; <?php echo date("Y"); ?> Lendzondo Hospital &mdash;
        Student: <strong><?php echo STUDENT_NAME; ?></strong> |
        Registration No: <strong><?php echo STUDENT_REG; ?></strong>
    </footer>
</body>
</html>
