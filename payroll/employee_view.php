<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}
include "db.php";
$sql = "
SELECT 
    e.employee_id,
    e.name,
    e.designation,
    e.city,
    e.state,
    e.country,
    d.name AS department_name
FROM employee e
LEFT JOIN department d
    ON e.department_id = d.department_id
ORDER BY e.employee_id DESC
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Employees</title>
    <link rel="stylesheet" href="css/style.css?v=2024">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="app">
<div class="glass">

<div class="page-header">
    <i class="fa-solid fa-users"></i>
    <h2>Employees</h2>
    <p>Edit employee details, department, and address</p>
</div>

<div class="content-box table-box">
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Designation</th>
    <th>Department</th>
    <th>Address</th>
    <th>Actions</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['employee_id'] ?></td>

    <td><?= htmlspecialchars($row['name']) ?></td>

    <td><?= htmlspecialchars($row['designation']) ?></td>

    <td>
        <strong><?= htmlspecialchars($row['department_name'] ?? 'N/A') ?></strong>
    </td>

    <td>
        <?= htmlspecialchars($row['city']) ?>,
        <?= htmlspecialchars($row['state']) ?>,
        <?= htmlspecialchars($row['country']) ?>
    </td>

    <td>
        <a href="employee_edit.php?id=<?= $row['employee_id'] ?>"
           title="Edit Department & Address">
            <i class="fa-solid fa-pen"></i> Edit
        </a>

        &nbsp; | &nbsp;

        <a href="employee_delete.php?id=<?= $row['employee_id'] ?>"
           onclick="return confirm('Delete this employee?');"
           title="Delete Employee">
            <i class="fa-solid fa-trash"></i> Delete
        </a>
    </td>
</tr>
<?php } ?>

</table>
</div>

<div class="center">
    <a href="dashboard.php"> Back to Dashboard</a>
</div>

</div>
</div>

</body>
</html>
