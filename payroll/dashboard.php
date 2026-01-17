<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];

$employee_name = '';
$employee_id   = '';

if ($role === 'employee') {
    include "db.php";

    if (isset($_SESSION['employee_id'])) {
        $employee_id = $_SESSION['employee_id'];

        $stmt = $conn->prepare(
            "SELECT name FROM employee WHERE employee_id = ?"
        );
        $stmt->bind_param("i", $employee_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $employee_name = $row['name'];
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <link rel="stylesheet" href="css/style.css?v=2024">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="app">
<div class="glass">

    <h2><?= ucfirst($role) ?> Dashboard</h2>
    <?php if ($role === 'admin') { ?>
    <div class="dashboard-cards">

        <a href="employee_add.php">
            <div class="dashboard-card">
                <i class="fa-solid fa-user-plus"></i>
                <h3>Add Employee</h3>
            </div>
        </a>

        <a href="employee_view.php">
            <div class="dashboard-card">
                <i class="fa-solid fa-users"></i>
                <h3>View Employees</h3>
            </div>
        </a>

        <a href="attendance_view.php">
            <div class="dashboard-card">
                <i class="fa-solid fa-calendar-check"></i>
                <h3>Attendance</h3>
            </div>
        </a>

        <a href="salary_add.php">
            <div class="dashboard-card">
                <i class="fa-solid fa-money-check-dollar"></i>
                <h3>Salary Structure</h3>
            </div>
        </a>

        <a href="leave_requests.php">
            <div class="dashboard-card">
                <i class="fa-solid fa-plane"></i>
                <h3>Leave Requests</h3>
            </div>
        </a>
        <a href="allowance_requests.php">
            <div class="dashboard-card">
                <i class="fa-solid fa-coins"></i>
                <h3>Allowance Requests</h3>
            </div>
        </a>

        <a href="feedback_add.php">
            <div class="dashboard-card">
                <i class="fa-solid fa-comments"></i>
                <h3>Salary Feedback</h3>
            </div>
        </a>

        <a href="logout.php">
            <div class="dashboard-card">
                <i class="fa-solid fa-right-from-bracket"></i>
                <h3>Logout</h3>
            </div>
        </a>

    </div>
    <?php } ?>

    <?php if ($role === 'employee') { ?>

    <div class="center" style="margin-bottom:20px;">
        <h3>Welcome, <?= htmlspecialchars($employee_name) ?></h3>
        <p>Employee ID: <strong><?= htmlspecialchars($employee_id) ?></strong></p>
    </div>

    <div class="dashboard-cards">

        <a href="attendance_my.php">
            <div class="dashboard-card">
                <i class="fa-solid fa-calendar-days"></i>
                <h3>My Attendance</h3>
            </div>
        </a>

        <a href="salary_view.php">
            <div class="dashboard-card">
                <i class="fa-solid fa-wallet"></i>
                <h3>My Salary</h3>
            </div>
        </a>

        <a href="leave_apply.php">
            <div class="dashboard-card">
                <i class="fa-solid fa-plane-departure"></i>
                <h3>Apply Leave</h3>
            </div>
        </a>
        <a href="leave_my.php">
            <div class="dashboard-card">
                <i class="fa-solid fa-clock"></i>
                <h3>My Leave Status</h3>
            </div>
        </a>
        <a href="allowance_apply.php">
            <div class="dashboard-card">
                <i class="fa-solid fa-hand-holding-dollar"></i>
                <h3>Apply Allowance</h3>
            </div>
        </a>
        <a href="feedback_view.php">
            <div class="dashboard-card">
                <i class="fa-solid fa-piggy-bank"></i>
                <h3>Salary Advice</h3>
            </div>
        </a>

        <a href="logout.php">
            <div class="dashboard-card">
                <i class="fa-solid fa-right-from-bracket"></i>
                <h3>Logout</h3>
            </div>
        </a>


    </div>
    <?php } ?>

</div>
</div>

</body>
</html>
