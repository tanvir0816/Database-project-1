<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include "db.php";

if (isset($_GET['action'], $_GET['id'])) {

    $id = (int) $_GET['id'];
    $action = $_GET['action'];

    if ($action === 'approve') {
        $conn->query(
            "UPDATE allowance_request
             SET status = 'Approved'
             WHERE request_id = $id AND status = 'Pending'"
        );
    }

    if ($action === 'reject') {
        $conn->query(
            "UPDATE allowance_request
             SET status = 'Rejected'
             WHERE request_id = $id AND status = 'Pending'"
        );
    }
}

$result = $conn->query(
"SELECT 
    ar.request_id,
    e.name AS employee_name,
    a.allowance_type,
    ar.amount,
    ar.reason,
    ar.status,
    ar.applied_date
FROM allowance_request ar
JOIN employee e ON ar.employee_id = e.employee_id
JOIN allowance a ON ar.allowance_id = a.allowance_id
ORDER BY ar.applied_date DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Allowance Requests</title>
    <link rel="stylesheet" href="css/style.css?v=2024">
</head>
<body>

<div class="app">
<div class="glass">

<div class="page-header">
    <h2>Allowance Requests</h2>
    <p>Admin approval panel</p>
</div>

<div class="content-box table-box">
<table class="leave-table">
<tr>
    <th>Employee</th>
    <th>Allowance Type</th>
    <th>Amount</th>
    <th>Reason</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= htmlspecialchars($row['employee_name']) ?></td>
    <td><?= htmlspecialchars($row['allowance_type']) ?></td>
    <td><?= number_format($row['amount'], 2) ?></td>
    <td><?= htmlspecialchars($row['reason']) ?></td>

    <td>
        <span class="leave-status <?= $row['status'] ?>">
            <?= $row['status'] ?>
        </span>
    </td>

    <td>
        <?php if ($row['status'] === 'Pending') { ?>
            <a class="leave-btn approve"
               href="?action=approve&id=<?= $row['request_id'] ?>">
               Approve
            </a>

            <a class="leave-btn reject"
               href="?action=reject&id=<?= $row['request_id'] ?>">
               Reject
            </a>
        <?php } else { ?>
            —
        <?php } ?>
    </td>
</tr>
<?php } ?>
</table>
</div>

<div class="center">
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>

</div>
</div>

</body>
</html>
