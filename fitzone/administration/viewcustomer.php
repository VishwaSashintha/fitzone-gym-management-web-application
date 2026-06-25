<?php

include '../db.php';


$customers = [];

$sql = "SELECT full_name, dob, phone, email FROM customers";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
} else {
    die("Error fetching customers: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Customers</title>
    <link rel="stylesheet" href="viewcustomer.css">
</head>
<body>

<div class="sidebar">
    <h2 class="logo">FitZone</h2> 
    <a href="staff_dashboard.php">Dashboard</a>
    <a href="view_classes.php">View Classes</a>
    <a class="active" href="viewcustomer.php">View Members</a>
    <a href="view_trainers.php">View Trainers</a>
    <a href="administration.php?logout=true">Logout</a>
</div>



<div class="content">
    <section class="staff-dashboard">
    <h2>Customer List</h2>

    <table>
        <tr>
            <th>Full Name</th>
            <th>Date of Birth</th>
            <th>Phone</th>
            <th>Email</th>
        </tr>

        <?php if (!empty($customers)): ?>
            <?php foreach ($customers as $customer): ?>
                <tr>
                    <td><?= htmlspecialchars($customer['full_name']) ?></td>
                    <td><?= htmlspecialchars($customer['dob']) ?></td>
                    <td><?= htmlspecialchars($customer['phone']) ?></td>
                    <td><?= htmlspecialchars($customer['email']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No customers found.</td>
            </tr>
        <?php endif; ?>
    </table>
    </section>
</div>

</body>
</html>
