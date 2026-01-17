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
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $employee_id = $_POST['employee_id'];
    $income_tax  = $_POST['income_tax'];
    $pension     = $_POST['pension'];
    $loan        = $_POST['loan_installment'];
    $other       = $_POST['other_deductions'];

    $stmt = $conn->prepare(
        "INSERT INTO tax
        (employee_id, income_tax, pension, loan_installment, other_deductions)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            income_tax = VALUES(income_tax),
            pension = VALUES(pension),
            loan_installment = VALUES(loan_installment),
            other_deductions = VALUES(other_deductions)"
    );

    $stmt->bind_param("idddd",
        $employee_id,
        $income_tax,
        $pension,
        $loan,
        $other
    );

    $stmt->execute();
    $message = "✅ Tax & deductions saved successfully.";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Tax & Deduction</title>
<link rel="stylesheet" href="css/style.css?v=2024">
</head>
<body>

<div class="app">
<div class="glass">

<h2>Tax & Deduction</h2>

<?php if ($message): ?>
<p class="leave-message"><?= $message ?></p>
<?php endif; ?>

<div class="content-box">
<form method="post">

<label>Employee</label>
<select name="employee_id" required>
<option value="">Select Employee</option>
<?php while ($e = $employees->fetch_assoc()): ?>
<option value="<?= $e['employee_id'] ?>">
<?= htmlspecialchars($e['name']) ?>
</option>
<?php endwhile; ?>
</select>

<label>Income Tax</label>
<input type="number" step="0.01" name="income_tax" required>

<label>Pension</label>
<input type="number" step="0.01" name="pension" required>

<label>Loan Installment</label>
<input type="number" step="0.01" name="loan_installment" required>

<label>Other Deductions</label>
<input type="number" step="0.01" name="other_deductions" required>

<button type="submit">Save</button>
</form>
</div>

<a href="dashboard.php">⬅ Back to Dashboard</a>

</div>
</div>
</body>
</html>
