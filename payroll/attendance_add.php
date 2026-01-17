<?php
session_start();
if ($_SESSION['role'] !== 'admin') die("Access denied");
include "db.php";

$conn->query(
"INSERT INTO attendance (employee_id,date,status)
VALUES ($_POST[employee_id],'$_POST[date]','$_POST[status]')"
);
header("Location: dashboard.php");
