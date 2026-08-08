<?php
/**
 * Save Appointment - receives form data and inserts into MySQL
 * Student: LENDZONDZO KLEIN | Reg No: 27226
 */
require_once "db.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $patient_name     = trim($_POST["patient_name"] ?? "");
    $phone_number     = trim($_POST["phone_number"] ?? "");
    $gender           = trim($_POST["gender"] ?? "");
    $age              = trim($_POST["age"] ?? "");
    $department       = trim($_POST["department"] ?? "");
    $doctor_name      = trim($_POST["doctor_name"] ?? "");
    $appointment_date = trim($_POST["appointment_date"] ?? "");
    $appointment_time = trim($_POST["appointment_time"] ?? "");
    $symptoms         = trim($_POST["symptoms"] ?? "");
    $status           = "Pending";
    $student_identifier = STUDENT_IDENTIFIER;

    // Validate required fields
    if (
        $patient_name === "" ||
        $phone_number === "" ||
        $gender === "" ||
        $age === "" ||
        $department === "" ||
        $doctor_name === "" ||
        $appointment_date === "" ||
        $appointment_time === "" ||
        $symptoms === ""
    ) {
        $message = "Error: All required fields must be filled in. Please go back and complete the form.";
        $message_type = "error";
    } else {
        $sql = "INSERT INTO appointments
                (patient_name, phone_number, gender, age, department, doctor_name,
                 appointment_date, appointment_time, symptoms, status, student_identifier)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            $age_int = (int) $age;
            mysqli_stmt_bind_param(
                $stmt,
                "sssisssssss",
                $patient_name,
                $phone_number,
                $gender,
                $age_int,
                $department,
                $doctor_name,
                $appointment_date,
                $appointment_time,
                $symptoms,
                $status,
                $student_identifier
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Appointment saved successfully! Status has been set to Pending.";
                $message_type = "success";
            } else {
                $message = "Error saving appointment: " . htmlspecialchars(mysqli_stmt_error($stmt));
                $message_type = "error";
            }

            mysqli_stmt_close($stmt);
        } else {
            $message = "Error preparing statement: " . htmlspecialchars(mysqli_error($conn));
            $message_type = "error";
        }
    }
} else {
    $message = "Invalid request. Please submit the appointment form.";
    $message_type = "error";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Save Appointment | Hospital Appointment System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <div class="brand">
                <h1>Lendzondo Hospital</h1>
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
            <a href="add_appointment.php">Add Appointment</a>
            <a href="view_appointments.php">View Appointments</a>
        </div>
    </nav>

    <main class="container">
        <h1 class="page-title">Save Appointment</h1>

        <div class="alert alert-<?php echo $message_type === "success" ? "success" : "error"; ?>">
            <?php echo $message; ?>
            <?php if ($message_type === "success"): ?>
                <p style="margin-top: 0.75rem;">
                    <a href="view_appointments.php">View all appointments</a> |
                    <a href="add_appointment.php">Add another appointment</a>
                </p>
            <?php else: ?>
                <p style="margin-top: 0.75rem;">
                    <a href="add_appointment.php">Go back to the form</a>
                </p>
            <?php endif; ?>
        </div>
    </main>

    <footer class="site-footer">
        &copy; <?php echo date("Y"); ?> Lendzondo Hospital &mdash;
        Student: <strong><?php echo STUDENT_NAME; ?></strong> |
        Registration No: <strong><?php echo STUDENT_REG; ?></strong>
    </footer>
</body>
</html>
<?php
mysqli_close($conn);
?>
