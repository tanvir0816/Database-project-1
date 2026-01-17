<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}

include "db.php";
$stmt = $conn->prepare("
    SELECT 
        e.employee_id,
        e.name,
        a.attendance_date,
        a.status
    FROM attendance a
    JOIN employee e ON a.employee_id = e.employee_id
    ORDER BY a.attendance_date DESC
");
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance Records</title>
    <link rel="stylesheet" href="css/style.css?v=2024">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="app">
<div class="glass">

<div class="page-header">
    <i class="fa-solid fa-calendar-check"></i>
    <h2>Attendance</h2>
    <p>Employee attendance records</p>
</div>

<div class="content-box table-box">
<table>
    <tr>
        <th>Employee ID</th>
        <th>Name</th>
        <th>Date</th>
        <th>Status</th>
    </tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['employee_id'] ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['attendance_date']) ?></td>
    <td><?= htmlspecialchars($row['status']) ?></td>
</tr>
<?php } ?>

</table>
</div>

<div class="center">
    <a href="dashboard.php"> Back to Dashboard</a>
</div>

</div>
</div>

</body>
</html>
