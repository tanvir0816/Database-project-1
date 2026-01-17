<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
include "db.php";
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    header("Location: leave_apply.html");
    exit();
}
if (!isset($_SESSION['employee_id'])) {
    die("ERROR: Employee not logged in");
}
$employee_id = $_SESSION['employee_id'];
$start_date  = $_POST['start_date'] ?? '';
$end_date    = $_POST['end_date'] ?? '';
$reason      = $_POST['reason'] ?? '';

if ($start_date === '' || $end_date === '' || $reason === '') {
    die("ERROR: Missing form data");
}
$stmt = $conn->prepare(
    "INSERT INTO leave_record 
     (employee_id, start_date, end_date, reason, status)
     VALUES (?, ?, ?, ?, 'Pending')"
);
if (!$stmt) {
    die("SQL PREPARE ERROR: " . $conn->error);
}
$stmt->bind_param("isss", $employee_id, $start_date, $end_date, $reason);
if (!$stmt->execute()) {
    die("SQL EXECUTE ERROR: " . $stmt->error);
}
header("Location: leave_my.php");
exit();
?>
