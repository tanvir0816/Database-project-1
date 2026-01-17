<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}

include "db.php";
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $stmt = $conn->prepare(
        "UPDATE leave_record 
         SET status = 'Approved' 
         WHERE leave_id = ? AND status = 'Pending'"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $stmt = $conn->prepare(
        "UPDATE leave_record 
         SET status = 'Rejected' 
         WHERE leave_id = ? AND status = 'Pending'"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
$result = $conn->query(
    "SELECT 
        l.leave_id,
        e.name,
        l.start_date,
        l.end_date,
        l.reason,
        l.status
     FROM leave_record l
     JOIN employee e 
        ON l.employee_id = e.employee_id
     ORDER BY l.leave_id DESC"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Leave Requests</title>
    <link rel="stylesheet" href="css/style.css?v=999">
</head>
<body>

<div class="app">
<div class="glass">

<h2>Leave Requests (Admin)</h2>

<table>
<tr>
    <th>Employee</th>
    <th>Start</th>
    <th>End</th>
    <th>Reason</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= $row['start_date'] ?></td>
    <td><?= $row['end_date'] ?></td>
    <td><?= htmlspecialchars($row['reason']) ?></td>

    <td>
        <span class="leave-status <?= $row['status'] ?>">
            <?= $row['status'] ?>
        </span>
    </td>

    <td>
        <?php if ($row['status'] === 'Pending') { ?>
            <a class="leave-btn approve"
               href="?approve=<?= $row['leave_id'] ?>"
               onclick="return confirm('Approve this leave?');">
               Approve
            </a>

            <a class="leave-btn reject"
               href="?reject=<?= $row['leave_id'] ?>"
               onclick="return confirm('Reject this leave?');">
               Reject
            </a>
        <?php } else { ?>
            <em>Finalized</em>
        <?php } ?>
    </td>
</tr>
<?php endwhile; ?>

</table>

<div class="center">
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>

</div>
</div>

</body>
</html>
