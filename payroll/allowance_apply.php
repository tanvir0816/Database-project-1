<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') {
    header("Location: login.php");
    exit();
}

include "db.php";

$employee_id = $_SESSION['employee_id'];
$message = "";
$currentYear = date("Y");
$countStmt = $conn->prepare(
    "SELECT COUNT(*) AS total 
     FROM allowance_request 
     WHERE employee_id = ? AND YEAR(applied_date) = ?"
);
$countStmt->bind_param("ii", $employee_id, $currentYear);
$countStmt->execute();
$countResult = $countStmt->get_result();
$appliedCount = $countResult->fetch_assoc()['total'];
$allowances = $conn->query(
    "SELECT allowance_id, allowance_type FROM allowance"
);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($appliedCount >= 2) {
        $message = "❌ You can apply for allowance only 2 times per year.";
    } else {
        $allowance_id = $_POST['allowance_id'];
        $amount       = $_POST['amount'];
        $reason       = $_POST['reason'];

        $stmt = $conn->prepare(
            "INSERT INTO allowance_request
            (employee_id, allowance_id, amount, reason, status, applied_date)
            VALUES (?, ?, ?, ?, 'Pending', CURDATE())"
        );
        $stmt->bind_param("iids",
            $employee_id,
            $allowance_id,
            $amount,
            $reason
        );
        $stmt->execute();

        $message = "✅ Allowance applied successfully. Status: Pending approval.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Apply Allowance</title>
    <link rel="stylesheet" href="css/style.css?v=2024">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="app">
<div class="glass">

<div class="page-header">
    <i class="fa-solid fa-hand-holding-dollar"></i>
    <h2>Apply Allowance</h2>
    <p>You can apply for allowance only 2 times per year</p>
</div>

<?php if (!empty($message)) { ?>
    <div class="leave-message">
        <?= htmlspecialchars($message) ?>
    </div>
<?php } ?>

<div class="content-box">
<form method="post">

    <label>Allowance Type</label>
    <select name="allowance_id" required>
        <option value="">Select Allowance</option>
        <?php while ($a = $allowances->fetch_assoc()) { ?>
            <option value="<?= $a['allowance_id'] ?>">
                <?= htmlspecialchars($a['allowance_type']) ?>
            </option>
        <?php } ?>
    </select>

    <label>Requested Amount</label>
    <input type="number" step="0.01" name="amount" required>

    <label>Reason</label>
    <textarea name="reason" required></textarea>

    <button type="submit">Apply Allowance</button>

</form>
</div>

<div class="center">
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>

</div>
</div>

</body>
</html>
