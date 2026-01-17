<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') {
    header("Location: login.html");
    exit();
}

include "db.php";

$employee_id = $_SESSION['employee_id'];

$stmt = $conn->prepare("
    SELECT comment, feedback_date
    FROM salary_feedback
    WHERE employee_id = ?
    ORDER BY feedback_date DESC
");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Salary Feedback</title>

    <link rel="stylesheet" href="css/style.css?v=2024">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="app">
<div class="glass">

    <div class="page-header">
        <i class="fa-solid fa-piggy-bank"></i>
        <h2>Salary Feedback</h2>
        <p>Your personal salary & spending advice</p>
    </div>

    <div class="content-box">
        <h3>Feedback History</h3>

        <?php if ($result->num_rows === 0) { ?>
            <p class="center">No feedback available yet.</p>
        <?php } ?>

        <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="feedback">
                <p><?= htmlspecialchars($row['comment']) ?></p>
                <small>Given on: <?= htmlspecialchars($row['feedback_date']) ?></small>
            </div>
        <?php } ?>

    </div>

    <div class="center">
        <a href="dashboard.php"> Back to Dashboard</a>
    </div>

</div>
</div>

</body>
</html>
