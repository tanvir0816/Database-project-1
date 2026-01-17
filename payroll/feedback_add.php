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

    $employee_id = $_POST['employee_id'] ?? '';
    $comment     = $_POST['comment'] ?? '';

    if ($employee_id !== '' && $comment !== '') {

        $stmt = $conn->prepare(
            "INSERT INTO salary_feedback (employee_id, comment, feedback_date)
             VALUES (?, ?, CURDATE())"
        );
        $stmt->bind_param("is", $employee_id, $comment);
        $stmt->execute();

        $message = "Salary feedback added successfully.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Salary Feedback</title>
    <link rel="stylesheet" href="css/style.css?v=2024">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="app">
<div class="glass">

<div class="page-header">
    <i class="fa-solid fa-comments"></i>
    <h2>Salary Feedback</h2>
    <p>Admin provides salary & spending advice</p>
</div>

<?php if ($message) { ?>
    <p class="center" style="color:#00cec9;font-weight:600;">
        <?= htmlspecialchars($message) ?>
    </p>
<?php } ?>

<div class="content-box">
<form method="post">

    <label>Select Employee</label>
    <select name="employee_id" required>
        <option value="">Select Employee</option>
        <?php while ($e = $employees->fetch_assoc()) { ?>
            <option value="<?= $e['employee_id'] ?>">
                <?= htmlspecialchars($e['name']) ?>
            </option>
        <?php } ?>
    </select>

    <label>Feedback</label>
    <textarea name="comment" required
              placeholder="Salary advice, spending suggestions, etc."></textarea>

    <button type="submit">Submit Feedback</button>

</form>
</div>

<div class="center">
    <a href="dashboard.php"> Back to Dashboard</a>
</div>

</div>
</div>

</body>
</html>
