<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') {
    header("Location: login.html");
    exit();
}

include "db.php";

$employee_id = $_SESSION['employee_id'];
$today = date('Y-m-d');
$check = $conn->prepare(
    "SELECT attendance_id FROM attendance 
     WHERE employee_id = ? AND attendance_date = ?"
);
$check->bind_param("is", $employee_id, $today);
$check->execute();
$already_marked = $check->get_result()->num_rows > 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$already_marked) {
    $status = $_POST['status'];

    $stmt = $conn->prepare(
        "INSERT INTO attendance (employee_id, attendance_date, status)
         VALUES (?, ?, ?)"
    );
    $stmt->bind_param("iss", $employee_id, $today, $status);
    $stmt->execute();

    header("Location: attendance_my.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Attendance</title>
    <link rel="stylesheet" href="css/style.css?v=2024">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="app">
<div class="glass">

<div class="page-header">
    <i class="fa-solid fa-calendar-day"></i>
    <h2>My Attendance</h2>
    <p><?= date('d M Y') ?></p>
</div>

<div class="content-box center">

<?php if ($already_marked) { ?>
    <h3 style="color:#00cec9;">✔ Attendance already marked for today</h3>
<?php } else { ?>
    <form method="post">
        <button type="submit" name="status" value="Present">
            ✅ Mark Present
        </button>
        <br><br>
        <button type="submit" name="status" value="Absent"
                style="background:linear-gradient(135deg,#ff7675,#d63031);">
            ❌ Mark Absent
        </button>
    </form>
<?php } ?>

</div>

<div class="center">
    <a href="dashboard.php"> Back to Dashboard</a>
</div>

</div>
</div>

</body>
</html>
