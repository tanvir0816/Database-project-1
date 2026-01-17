<?php
session_start();
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username !== '' && $password !== '') {

        $hashed = hash("sha256", $password);

        $stmt = $conn->prepare(
            "SELECT user_id, role, employee_id 
             FROM users 
             WHERE username = ? AND password = ?"
        );
        $stmt->bind_param("ss", $username, $hashed);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            $_SESSION['user_id']     = $row['user_id'];
            $_SESSION['role']        = $row['role'];
            $_SESSION['employee_id'] = $row['employee_id'];

            header("Location: dashboard.php");
            exit();
        }

        $error = "Invalid username or password.";
    } else {
        $error = "Please enter username and password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css?v=2024">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="app">
<div class="glass login-box">

    <div class="logo">
        <i class="fa-solid fa-users-gear"></i>
    </div>

    <h2>Payroll Management</h2>
    <p class="subtitle">Employee Salary & Finance System</p>

    <?php if (!empty($error)) { ?>
        <p style="color:#ff7675; text-align:center; font-weight:600;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php } ?>

    <form method="post">

        <div class="input-group">
            <i class="fa-solid fa-user"></i>
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="input-group">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit">Login</button>
    </form>

    <p class="center">
        New employee?
        <a href="signup.php">Create account</a>
    </p>

</div>
</div>

</body>
</html>
