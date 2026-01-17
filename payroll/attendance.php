<?php
include "db.php";

$employee_id = $_POST['employee_id'];
$date = $_POST['date'];
$check_in = $_POST['check_in'];
$check_out = $_POST['check_out'];

$sql = "INSERT INTO attendance
(employee_id, date, check_in_time, check_out_time)
VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("isss",
    $employee_id,
    $date,
    $check_in,
    $check_out
);

$stmt->execute();
echo "Attendance saved";
?>
