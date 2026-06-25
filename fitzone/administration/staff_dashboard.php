<?php
session_start();
if ($_SESSION['role'] !== 'staff') {
    header("Location: staff_login.php");
    exit;
}


if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: staff_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - FitZone Fitness Center</title>
    <link rel="stylesheet" href="staff_dashboard.css">
</head>
<body>

<div class="sidebar">
    <h2 class="logo">FitZone</h2> 
    <a class="active" href="staff_dashboard.php">Dashboard</a>
    <a href="view_classes.php">View Classes</a>
    <a href="viewcustomer.php">View Members</a>
    <a href="view_trainers.php">View Trainers</a>
    <a href="administration.php?logout=true">Logout</a>
</div>

<div class="content">
    <section class="staff-dashboard">
        <h1>Staff Dashboard</h1>
        <p>Manage classes, view members, and more.</p>
    </section>
</div>

</body>
</html>
