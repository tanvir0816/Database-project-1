<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include "db.php";

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $employee_id    = $_POST['employee_id'] ?? '';
    $basic_salary   = $_POST['basic_salary'] ?? '';
    $grade          = $_POST['grade'] ?? '';
    $effective_from = $_POST['effective_from'] ?? '';

    if ($employee_id && $basic_salary && $grade && $effective_from) {
        $check = $conn->prepare(
            "SELECT salary_id FROM salary_structure WHERE employee_id = ?"
        );
        $check->bind_param("i", $employee_id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $stmt = $conn->prepare(
                "UPDATE salary_structure
                 SET basic_salary = ?, grade = ?, effective_from = ?
                 WHERE employee_id = ?"
            );
            $stmt->bind_param(
                "dssi",
                $basic_salary,
                $grade,
                $effective_from,
                $employee_id
            );
            $stmt->execute();

            $message = "✅ Salary updated successfully.";

        } else {
            $stmt = $conn->prepare(
                "INSERT INTO salary_structure
                 (employee_id, basic_salary, grade, effective_from)
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param(
                "idss",
                $employee_id,
                $basic_salary,
                $grade,
                $effective_from
            );
            $stmt->execute();

            $message = "✅ Salary added successfully.";
        }

    } else {
        $message = "❌ All fields are required.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Salary Saved</title>
    <link rel="stylesheet" href="css/style.css?v=2024">
</head>
<body>

<div class="app">
<div class="glass center">

    <h3><?= htmlspecialchars($message) ?></h3>

    <div style="margin-top:25px;">
        <button onclick="window.location.href='dashboard.php'">
             Back to Dashboard
        </button>
    </div>

</div>
</div>

</body>
</html>
