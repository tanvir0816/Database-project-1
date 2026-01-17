<?php
session_start();
include "db.php";

if (!isset($_SESSION['employee_id'])) {
    die("Not logged in");
}

$employee_id = $_SESSION['employee_id'];

$result = $conn->query(
    "SELECT leave_id, start_date, end_date, reason, status
     FROM leave_record
     WHERE employee_id = $employee_id
     ORDER BY applied_at DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Leave Requests</title>
    <link rel="stylesheet" href="css/style.css?v=999">

</head>
<body>

<div class="app">
<div class="glass">

<h2>My Leave Requests</h2>

<table>
<tr>
    <th>ID</th>
    <th>Start</th>
    <th>End</th>
    <th>Reason</th>
    <th>Status</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['leave_id'] ?></td>
    <td><?= $row['start_date'] ?></td>
    <td><?= $row['end_date'] ?></td>
    <td><?= $row['reason'] ?></td>
    <td><b><?= $row['status'] ?></b></td>
</tr>
<?php endwhile; ?>

</table>

<div class="center" style="margin-top:20px;">
    <a href="dashboard.php">  Back to Dashboard</a>
</div>
</div>
</div>

</body>
</html>
