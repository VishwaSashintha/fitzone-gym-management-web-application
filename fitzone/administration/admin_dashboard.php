<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}


if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: administration.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FitZone Fitness Center</title>
    <link rel="stylesheet" href="admin_dashboard.css">
</head>
<body>

<div class="sidebar">
    <h2 class="logo">FitZone</h2>
    <a class="active" href="admin_dashboard.php">Dashboard</a>
    <a href="manage_trainers.php">Manage Trainers</a>
    <a href="manage_classes.php">Manage Classes</a>
    <a href="our_fitness_classes.php">Our Fitness Classes</a>
    <a href="manage_memberships.php">Manage Memberships</a>
    <a href="add_staff_login.php">Add Staff</a>
    <a href="new_add_admin.php">Add Admin</a>
    <a href="admin_dashboard.php?logout=true">Logout</a>
</div>

<div class="content">
    <section class="admin-dashboard">
        <h1>Admin Dashboard</h1>
        <p>Manage the fitness center: trainers, classes, memberships.</p>
    </section>
</div>

</body>
</html>
