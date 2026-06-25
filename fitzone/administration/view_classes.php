<?php
session_start();
if ($_SESSION['role'] !== 'staff') {
    header("Location: staff_login.php");
    exit;
}

include("../db.php");

$sql = "SELECT c.id, c.class_name, c.description, c.schedule, t.name AS trainer_name 
        FROM classes c
        LEFT JOIN trainers t ON c.trainer_id = t.id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Classes - FitZone</title>
    <link rel="stylesheet" href="view_classes.css">
</head>
<body>

<div class="sidebar">
    <h2 class="logo">FitZone</h2>
    <a href="staff_dashboard.php">Dashboard</a>
    <a class="active" href="view_classes.php">View Classes</a>
    <a href="viewcustomer.php">View Members</a>
    <a href="view_trainers.php">View Trainers</a>
    <a href="staff_dashboard.php?logout=true">Logout</a>
</div>

<div class="content">
    <div class="staff-dashboard">
        <h2>All Classes</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Class Name</th>
                    <th>Description</th>
                    <th>Schedule</th>
                    <th>Trainer</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['class_name']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td><?= htmlspecialchars($row['schedule']) ?></td>
                            <td><?= htmlspecialchars($row['trainer_name'] ?? 'Not Assigned') ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5">No classes found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
