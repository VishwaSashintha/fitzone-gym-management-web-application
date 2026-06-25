<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

$mysqli = new mysqli("localhost", "root", "", "fitzone");

$edit_id = $plan_name = $price = $features = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plan_name = $_POST['plan_name'];
    $price = $_POST['price'];
    $features = $_POST['features'];

    if (isset($_POST['update_membership'])) {
        $edit_id = $_POST['membership_id'];
        $stmt = $mysqli->prepare("UPDATE memberships SET plan_name=?, price=?, features=? WHERE id=?");
        $stmt->bind_param("sdsi", $plan_name, $price, $features, $edit_id);
        $stmt->execute();
        $stmt->close();
        $_SESSION['message'] = "Membership updated successfully!";
        header("Location: manage_memberships.php");
        exit;
    } elseif (isset($_POST['add_membership'])) {
        $stmt = $mysqli->prepare("INSERT INTO memberships (plan_name, price, features) VALUES (?, ?, ?)");
        $stmt->bind_param("sds", $plan_name, $price, $features);
        $stmt->execute();
        $stmt->close();
        $_SESSION['message'] = "Membership added successfully!";
        header("Location: manage_memberships.php");
        exit;
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $mysqli->prepare("DELETE FROM memberships WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $_SESSION['message'] = "Membership deleted successfully!";
    header("Location: manage_memberships.php");
    exit;
}

if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $stmt = $mysqli->prepare("SELECT * FROM memberships WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result_edit = $stmt->get_result();
    if ($result_edit->num_rows === 1) {
        $edit_row = $result_edit->fetch_assoc();
        $plan_name = $edit_row['plan_name'];
        $price = $edit_row['price'];
        $features = $edit_row['features'];
    }
    $stmt->close();
}

$result = $mysqli->query("SELECT * FROM memberships");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Memberships - FitZone</title>
    <link rel="stylesheet" href="manage_memberships.css">
</head>
<body>
<div class="sidebar">
    <h2 class="logo">FitZone</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage_trainers.php">Manage Trainers</a>
    <a href="manage_classes.php">Manage Classes</a>
    <a href="our_fitness_classes.php">Our Fitness Classes</a>
    <a class="active" href="manage_memberships.php">Manage Memberships</a>
    <a href="add_staff_login.php">Add Staff</a>
    <a href="new_add_admin.php">Add Admin</a>
    <a href="admin_dashboard.php?logout=true">Logout</a>
</div>
<div class="content">
    <section class="admin-dashboard">
        <h1>Manage Memberships</h1>

        <!-- Success Message -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="message">
                <?= $_SESSION['message']; ?>
                <?php unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="membership_id" value="<?= htmlspecialchars($edit_id) ?>">
            <input type="text" name="plan_name" placeholder="Plan Name" value="<?= htmlspecialchars($plan_name) ?>" required>
            <input type="number" step="0.01" name="price" placeholder="Price (LKR)" value="<?= htmlspecialchars($price) ?>" required>
            <textarea name="features" placeholder="List Features (one per line)" required><?= htmlspecialchars($features) ?></textarea>
            <?php if ($edit_id): ?>
                <button type="submit" name="update_membership">Update Membership</button>
            <?php else: ?>
                <button type="submit" name="add_membership">Add Membership</button>
            <?php endif; ?>
        </form>

        <br><br>
        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>Plan Name</th>
                <th>Price (LKR)</th>
                <th>Features</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['plan_name']) ?></td>
                <td><?= number_format($row['price'], 2) ?></td>
                <td>
                    <ul>
                        <?php foreach (explode("\n", $row['features']) as $feature): ?>
                            <li><?= htmlspecialchars($feature) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </td>
                <td>
                    <a href="?edit=<?= $row['id'] ?>">Edit</a> |
                    <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this membership?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </section>
</div>
</body>
</html>
