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

$filter_department = trim($_GET["department"] ?? "");
$search = trim($_GET["search"] ?? "");

$sql = "SELECT * FROM appointments WHERE 1=1";

if ($filter_department !== "") {
    $dept_safe = mysqli_real_escape_string($conn, $filter_department);
    $sql .= " AND department = '" . $dept_safe . "'";
}

if ($search !== "") {
    $search_safe = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (
        patient_name LIKE '%" . $search_safe . "%'
        OR phone_number LIKE '%" . $search_safe . "%'
        OR doctor_name LIKE '%" . $search_safe . "%'
        OR symptoms LIKE '%" . $search_safe . "%'
    )";
}

$sql .= " ORDER BY created_at DESC, id DESC";

$appointments = [];
$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $appointments[] = $row;
    }
}

$status_updated = isset($_GET["updated"]) && $_GET["updated"] === "1";
$status_error = isset($_GET["error"]) && $_GET["error"] === "1";

function status_class($status) {
    $s = strtolower(trim($status));
    if ($s === "approved") return "status-approved";
    if ($s === "cancelled") return "status-cancelled";
    if ($s === "completed") return "status-completed";
    return "status-pending";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Appointments | Hospital Appointment System</title>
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
            <a href="index.php">Home</a>
            <a href="add_appointment.php">Add Appointment</a>
            <a href="view_appointments.php" class="active">View Appointments</a>
        </div>
    </nav>

    <main class="container">
        <h1 class="page-title">View Appointments</h1>
        <p class="page-subtitle">All saved appointments ordered by newest first. Filter by department or search records.</p>

        <?php if ($status_updated): ?>
            <div class="alert alert-success">Appointment status updated successfully.</div>
        <?php endif; ?>
        <?php if ($status_error): ?>
            <div class="alert alert-error">Could not update appointment status. Please try again.</div>
        <?php endif; ?>

        <div class="panel" style="margin-bottom: 1.25rem;">
            <form method="GET" action="view_appointments.php" class="filter-bar">
                <div class="form-group">
                    <label for="department">Filter by Department</label>
                    <select id="department" name="department">
                        <option value="">-- All Departments --</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?php echo htmlspecialchars($dept); ?>"
                                <?php echo ($filter_department === $dept) ? "selected" : ""; ?>>
                                <?php echo htmlspecialchars($dept); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="search">Search</label>
                    <input type="text" id="search" name="search"
                           value="<?php echo htmlspecialchars($search); ?>"
                           placeholder="Name, phone, doctor, symptoms...">
                </div>
                <button type="submit" class="btn btn-primary">Apply Filter</button>
                <a href="view_appointments.php" class="btn btn-secondary">Clear</a>
            </form>
        </div>

        <div class="panel">
            <?php if (count($appointments) === 0): ?>
                <div class="empty-state">
                    <p>No appointments found.</p>
                    <p style="margin-top: 0.75rem;"><a href="add_appointment.php" class="btn btn-primary">Add Appointment</a></p>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient Name</th>
                                <th>Phone</th>
                                <th>Gender</th>
                                <th>Age</th>
                                <th>Department</th>
                                <th>Doctor</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Symptoms</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Update Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appointments as $row): ?>
                                <tr>
                                    <td><?php echo (int) $row["id"]; ?></td>
                                    <td><?php echo htmlspecialchars($row["patient_name"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["phone_number"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["gender"]); ?></td>
                                    <td><?php echo (int) $row["age"]; ?></td>
                                    <td><?php echo htmlspecialchars($row["department"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["doctor_name"]); ?></td>
                                    <td><?php echo htmlspecialchars($row["appointment_date"]); ?></td>
                                    <td><?php echo htmlspecialchars(substr($row["appointment_time"], 0, 5)); ?></td>
                                    <td class="symptoms-cell"><?php echo htmlspecialchars($row["symptoms"]); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo status_class($row["status"]); ?>">
                                            <?php echo htmlspecialchars($row["status"]); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($row["created_at"]); ?></td>
                                    <td>
                                        <form class="status-form" action="update_status.php" method="POST">
                                            <input type="hidden" name="id" value="<?php echo (int) $row["id"]; ?>">
                                            <select name="status" required>
                                                <?php
                                                $statuses = ["Pending", "Approved", "Cancelled", "Completed"];
                                                foreach ($statuses as $st):
                                                ?>
                                                    <option value="<?php echo $st; ?>"
                                                        <?php echo (strcasecmp($row["status"], $st) === 0) ? "selected" : ""; ?>>
                                                        <?php echo $st; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit">Update</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p style="margin-top: 1rem; color: var(--muted); font-size: 0.9rem;">
                    Total records: <strong><?php echo count($appointments); ?></strong>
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
