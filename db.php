<?php


$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "27226_LENDZONDZO_KLEIN_hospital";
$db_port = 3307;

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name, $db_port);

if (!$conn) {
    die(
        "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; padding: 20px; border: 2px solid #c0392b; background: #fdecea; color: #922b21; border-radius: 8px;'>"
        . "<h2>Database Connection Failed</h2>"
        . "<p>Unable to connect to the MySQL database.</p>"
        . "<p><strong>Error:</strong> " . htmlspecialchars(mysqli_connect_error()) . "</p>"
        . "<p>Please check that MySQL is running and the database "
        . "<strong>27226_LENDZONDZO_KLEIN_hospital</strong> exists.</p>"
        . "</div>"
    );
}

mysqli_set_charset($conn, "utf8mb4");

// Student identifier used when saving appointments
define("STUDENT_IDENTIFIER", "27226_LENDZONDZO_KLEIN");
define("STUDENT_NAME", "LENDZONDZO KLEIN");
define("STUDENT_REG", "27226");
?>
