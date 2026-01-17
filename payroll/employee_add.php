<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}

include "db.php";

$deptResult = $conn->query(
    "SELECT department_id, name FROM department ORDER BY name"
);

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name            = $_POST['name'];
    $designation     = $_POST['designation'];
    $date_of_joining = $_POST['date_of_joining'];
    $city            = $_POST['city'];
    $state           = $_POST['state'];
    $country         = $_POST['country'];

    $department_id   = $_POST['department_id'];

    $username = $_POST['username'];
    $password = hash("sha256", $_POST['password']);

    $conn->begin_transaction();

    try {

        $stmt1 = $conn->prepare(
            "INSERT INTO employee
            (name, designation, date_of_joining, city, state, country, department_id)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt1->bind_param(
            "ssssssi",
            $name,
            $designation,
            $date_of_joining,
            $city,
            $state,
            $country,
            $department_id
        );
        $stmt1->execute();

        $employee_id = $conn->insert_id;

        $stmt2 = $conn->prepare(
            "INSERT INTO users (employee_id, username, password, role)
             VALUES (?, ?, ?, 'employee')"
        );
        $stmt2->bind_param("iss", $employee_id, $username, $password);
        $stmt2->execute();

        $conn->commit();
        $message = "Employee added successfully.";

    } catch (Exception $e) {
        $conn->rollback();
        $message = "Error adding employee.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Employee</title>
    <link rel="stylesheet" href="css/style.css?v=2024">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="app">
<div class="glass">

<div class="page-header">
    <i class="fa-solid fa-user-plus"></i>
    <h2>Add Employee</h2>
    <p>Admin creates employee profile & login</p>
</div>

<?php if ($message) { ?>
    <p class="center" style="color:#00cec9;font-weight:600;">
        <?= htmlspecialchars($message) ?>
    </p>
<?php } ?>

<div class="content-box">
<form method="post">

    <h3>Employee Information</h3>

    <label>Full Name</label>
    <input type="text" name="name" required>

    <label>Designation</label>
    <input type="text" name="designation" required>

    <label>Date of Joining</label>
    <input type="date" name="date_of_joining" required>

    <label>City</label>
    <input type="text" name="city" required>

    <label>State</label>
    <input type="text" name="state" required>

    <label>Country</label>
    <input type="text" name="country" required>

    <label>Department</label>
    <select name="department_id" required>
        <option value="">Select Department</option>
        <?php while ($d = $deptResult->fetch_assoc()) { ?>
            <option value="<?= $d['department_id'] ?>">
                <?= htmlspecialchars($d['name']) ?>
            </option>
        <?php } ?>
    </select>

    <h3>Login Credentials</h3>

    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Add Employee</button>

</form>
</div>

<div class="center">
    <a href="dashboard.php"> Back to Dashboard</a>
</div>

</div>
</div>

</body>
</html>
