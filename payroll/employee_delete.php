<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}

include "db.php";

$employee_id = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM employee WHERE employee_id = ?");
$stmt->bind_param("i", $employee_id);
$stmt->execute();

header("Location: employee_view.php");
exit();
