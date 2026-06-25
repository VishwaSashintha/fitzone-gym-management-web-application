<?php 
session_start();
if ($_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}
include("../db.php");

// Add class
if (isset($_POST['add_class'])) {
    $class_name = $_POST['class_name'];
    $description = $_POST['description'];
    $schedule = $_POST['schedule'];
    $trainer_id = $_POST['trainer_id'];

    $stmt = $conn->prepare("INSERT INTO classes (class_name, description, schedule, trainer_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $class_name, $description, $schedule, $trainer_id);
    if ($stmt->execute()) {
        $_SESSION['message'] = "Class added successfully!";
    }
    $stmt->close();
    header("Location: manage_classes.php");
    exit;
}

// Delete class
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if ($conn->query("DELETE FROM classes WHERE id = $id")) {
        $_SESSION['message'] = "Class deleted successfully!";
    }
    header("Location: manage_classes.php");
    exit;
}

// Edit class
$edit_mode = false;
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM classes WHERE id = $id");
    $edit_data = $result->fetch_assoc();
}

// Update class
if (isset($_POST['update_class'])) {
    $id = $_POST['id'];
    $class_name = $_POST['class_name'];
    $description = $_POST['description'];
    $schedule = $_POST['schedule'];
    $trainer_id = $_POST['trainer_id'];

    $stmt = $conn->prepare("UPDATE classes SET class_name=?, description=?, schedule=?, trainer_id=? WHERE id=?");
    $stmt->bind_param("sssii", $class_name, $description, $schedule, $trainer_id, $id);
    if ($stmt->execute()) {
        $_SESSION['message'] = "Class updated successfully!";
    }
    $stmt->close();
    header("Location: manage_classes.php");
    exit;
}

$classes = $conn->query("SELECT * FROM classes");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Classes - FitZone</title>
    <link rel="stylesheet" href="manage_classes.css">
    <style>
        .message {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 10px;
            margin: 15px 0;
            border-radius: 5px;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="sidebar">
    <h2 class="logo">FitZone</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage_trainers.php">Manage Trainers</a>
    <a class="active" href="manage_classes.php">Manage Classes</a>
    <a href="our_fitness_classes.php">Our Fitness Classes</a>
    <a href="manage_memberships.php">Manage Memberships</a>
    <a href="add_staff_login.php">Add Staff</a>
    <a href="new_add_admin.php">Add Admin</a>
    <a href="admin_dashboard.php?logout=true">Logout</a>
</div>

<div class="content">
    <?php if (isset($_SESSION['message'])): ?>
        <div class="message">
            <?= $_SESSION['message']; unset($_SESSION['message']); ?>
        </div>
    <?php endif; ?>

    <div class="form-container">
        <h2><?= $edit_mode ? "Edit Class" : "Add New Class"; ?></h2>
        <form method="post">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
            <?php endif; ?>
            <label>Class Name:</label>
            <input type="text" name="class_name" required value="<?= $edit_mode ? $edit_data['class_name'] : '' ?>">

            <label>Description:</label>
            <input type="text" name="description" required value="<?= $edit_mode ? $edit_data['description'] : '' ?>">

            <label>Schedule:</label>
            <input type="datetime-local" name="schedule" required value="<?= $edit_mode ? date('Y-m-d\TH:i', strtotime($edit_data['schedule'])) : '' ?>">

            <label>Trainer ID:</label>
            <input type="text" name="trainer_id" required value="<?= $edit_mode ? $edit_data['trainer_id'] : '' ?>">

            <button type="submit" name="<?= $edit_mode ? 'update_class' : 'add_class' ?>">
                <?= $edit_mode ? 'Update Class' : 'Add Class' ?>
            </button>
        </form>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Class Name</th>
            <th>Description</th>
            <th>Schedule</th>
            <th>Trainer ID</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $classes->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['class_name'] ?></td>
            <td><?= $row['description'] ?></td>
            <td><?= $row['schedule'] ?></td>
            <td><?= $row['trainer_id'] ?></td>
            <td>
                <a href="?edit=<?= $row['id'] ?>">Edit</a> |
                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this class?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
