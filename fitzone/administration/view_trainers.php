<?php
include("../db.php");


$sql = "SELECT * FROM trainers";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Trainers</title>
    <link rel="stylesheet" href="view_trainers.css">
</head>
<body>


<div class="sidebar">
    <h2 class="logo">FitZone</h2> 
    <a href="staff_dashboard.php">Dashboard</a>
    <a href="view_classes.php">View Classes</a>
    <a href="viewcustomer.php">View Members</a>
    <a href="view_trainers.php" class="active">View Trainers</a>
    <a href="administration.php?logout=true">Logout</a>
</div>



<div class="content">
    <h2>Trainer Details</h2>

    <table class="trainer-table">
        <thead>
            <tr>
                <th>Trainer Name</th>
                <th>Specialty</th>
                <th>Certifications</th>
                <th>Image</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['specialty']); ?></td>
                        <td><?php echo htmlspecialchars($row['certifications']); ?></td>
                        <td>
                            <img src="../images/<?php echo htmlspecialchars($row['photo']); ?>" alt="Trainer Image" style="width: 100px; height: auto; border-radius: 6px;">
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">No trainers found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
