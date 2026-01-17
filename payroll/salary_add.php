<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include "db.php";
$employees = $conn->query(
    "SELECT employee_id, name FROM employee ORDER BY name"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Salary</title>
    <link rel="stylesheet" href="css/style.css?v=2024">
</head>
<body>

<div class="app">
<div class="glass">

<h2>Add Salary Structure</h2>

<form method="post" action="salary.php">

    <label>Employee</label>
    <select name="employee_id" required>
        <option value="">Select Employee</option>
        <?php while ($e = $employees->fetch_assoc()) { ?>
            <option value="<?= $e['employee_id'] ?>">
                <?= htmlspecialchars($e['name']) ?>
            </option>
        <?php } ?>
    </select>

    <label>Basic Salary</label>
    <input type="number" step="0.01" name="basic_salary" required>

    <label>Grade</label>
    <input type="text" name="grade" required>

    <label>Effective From</label>
    <input type="date" name="effective_from" required>

    <button type="submit">Save Salary</button>
</form>

<div class="center" style="margin-top:20px;">
    <a href="dashboard.php"> Back to Dashboard</a>
</div>

</div>
</div>

</body>
</html>
