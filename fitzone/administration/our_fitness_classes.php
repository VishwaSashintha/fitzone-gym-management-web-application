<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

include("../db.php");

if (isset($_POST['add'])) {
    $class_name = $_POST['class_name'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO class_listings (class_name, description) VALUES (?, ?)");
    $stmt->bind_param("ss", $class_name, $description);
    $stmt->execute();
    $stmt->close();
    $_SESSION['message'] = "Class added successfully!";
    header("Location: our_fitness_classes.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM class_listings WHERE id = $id");
    $_SESSION['message'] = "Class deleted successfully!";
    header("Location: our_fitness_classes.php");
    exit;
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $class_name = $_POST['class_name'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("UPDATE class_listings SET class_name = ?, description = ? WHERE id = ?");
    $stmt->bind_param("ssi", $class_name, $description, $id);
    $stmt->execute();
    $stmt->close();
    $_SESSION['message'] = "Class updated successfully!";
    header("Location: our_fitness_classes.php");
    exit;
}

$result = $conn->query("SELECT * FROM class_listings");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Our Fitness Classes - Admin</title>
    <link rel="stylesheet" href="our_fitness_classes.css">
</head>
<body>

<div class="sidebar">
    <h2 class="logo">FitZone</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage_trainers.php">Manage Trainers</a>
    <a href="manage_classes.php">Manage Classes</a>
    <a class="active" href="our_fitness_classes.php">Our Fitness Classes</a>
    <a href="manage_memberships.php">Manage Memberships</a>
    <a href="add_staff_login.php">Add Staff</a>
    <a href="new_add_admin.php">Add Admin</a>
    <a href="admin_dashboard.php?logout=true">Logout</a>
</div>

<div class="content">
    <h1>Manage Fitness Classes</h1>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="message">
            <?= $_SESSION['message']; ?>
            <?php unset($_SESSION['message']); ?>
        </div>
    <?php endif; ?>

    <form class="class-form" method="POST">
        <input type="hidden" name="id" value="">
        <input type="text" name="class_name" placeholder="Class Name" required>
        <textarea name="description" placeholder="Class Description" required></textarea>
        <button type="submit" name="add">Add Class</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Class Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <form method="POST">
                    <td>
                        <input type="text" name="class_name" value="<?= htmlspecialchars($row['class_name']) ?>">
                    </td>
                    <td>
                        <textarea name="description"><?= htmlspecialchars($row['description']) ?></textarea>
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    </td>
                    <td>
                        <button type="submit" name="update">Update</button>
                        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this class?')">Delete</a>
                    </td>
                </form>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
