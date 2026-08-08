<?php

require_once "db.php";

$allowed_statuses = ["Pending", "Approved", "Cancelled", "Completed"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = isset($_POST["id"]) ? (int) $_POST["id"] : 0;
    $status = trim($_POST["status"] ?? "");

    if ($id > 0 && in_array($status, $allowed_statuses, true)) {
        $sql = "UPDATE appointments SET status = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "si", $status, $id);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                header("Location: view_appointments.php?updated=1");
                exit;
            }
            mysqli_stmt_close($stmt);
        }
    }
}

mysqli_close($conn);
header("Location: view_appointments.php?error=1");
exit;
?>
