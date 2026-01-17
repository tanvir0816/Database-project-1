<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') {
    header("Location: login.php");
    exit();
}

include "db.php";

$employee_id = $_SESSION['employee_id'];
$stmt = $conn->prepare("
    SELECT basic_salary, grade, effective_from
    FROM salary_structure
    WHERE employee_id = ?
    ORDER BY effective_from DESC
    LIMIT 1
");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$result = $stmt->get_result();

$salary = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Salary</title>
    <link rel="stylesheet" href="css/style.css?v=2024">
</head>
<body>

<div class="app">
<div class="glass">

<h2>My Salary Details</h2>

<?php if (!$salary) { ?>
    <p class="center">Salary not assigned yet.</p>
<?php } else { ?>

<?php
$basic = $salary['basic_salary'];
$tax = $basic * 0.05;
$pension = $basic * 0.05;
$total_deduction = $tax + $pension;
$net_salary = $basic - $total_deduction;
?>

<div class="content-box table-box">
<table>
<tr><th>Basic Salary</th><td><?= number_format($basic, 2) ?></td></tr>
<tr><th>Income Tax (5%)</th><td><?= number_format($tax, 2) ?></td></tr>
<tr><th>Pension (5%)</th><td><?= number_format($pension, 2) ?></td></tr>
<tr><th>Total Deduction</th><td><?= number_format($total_deduction, 2) ?></td></tr>
<tr><th><strong>Net Salary</strong></th><td><strong><?= number_format($net_salary, 2) ?></strong></td></tr>
<tr><th>Grade</th><td><?= htmlspecialchars($salary['grade']) ?></td></tr>
<tr><th>Effective From</th><td><?= htmlspecialchars($salary['effective_from']) ?></td></tr>
</table>
</div>

<?php } ?>

<div class="center">
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>

</div>
</div>

</body>
</html>
