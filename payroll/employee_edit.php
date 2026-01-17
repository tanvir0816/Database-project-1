<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}

include "db.php";

$id = intval($_GET['id']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $designation = $_POST['designation'];

    $stmt = $conn->prepare(
        "UPDATE employee SET name=?, designation=? WHERE employee_id=?"
    );
    $stmt->bind_param("ssi", $name, $designation, $id);
    $stmt->execute();

    header("Location: employee_view.php");
    exit();
}
$res = $conn->query("SELECT * FROM employee WHERE employee_id=$id");
$emp = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee</title>
    <link rel="stylesheet" href="css/style.css?v=2024">
</head>
<body>

<div class="app">
<div class="glass">

<div class="page-header">
    <h2>Edit Employee</h2>
</div>

<div class="content-box">
<form method="post">
    <label>Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($emp['name']) ?>" required>

    <label>Designation</label>
    <input type="text" name="designation" value="<?= htmlspecialchars($emp['designation']) ?>" required>

    <button type="submit">Update</button>
</form>
</div>

<div class="center">
    <a href="employee_view.php"> Back to Dashboard</a>
</div>

</div>
</div>

</body>
</html>
