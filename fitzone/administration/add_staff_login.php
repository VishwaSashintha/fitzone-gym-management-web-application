<?php
session_start();


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}

include('../db.php'); 

$success = "";
$error = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $role = 'staff';

    if (empty($username) || empty($password) || empty($confirm_password)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
  
        $checkStmt = $conn->prepare("SELECT id FROM staff WHERE username = ?");
        $checkStmt->bind_param("s", $username);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $error = "Username already exists.";
        } else {
        
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

          
            $stmt = $conn->prepare("INSERT INTO staff (username, password, role) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashed_password, $role);

            if ($stmt->execute()) {
                $success = "Staff login added successfully!";
            } else {
                $error = "Error: " . $stmt->error;
            }

            $stmt->close();
        }
        $checkStmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Staff Login - FitZone</title>
    <link rel="stylesheet" href="add_staff_login.css">
</head>
<body>
<div class="sidebar">
    <h2 class="logo">FitZone</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage_trainers.php">Manage Trainers</a>
    <a href="manage_classes.php">Manage Classes</a>
    <a href="our_fitness_classes.php">Our Fitness Classes</a>
    <a href="manage_memberships.php">Manage Memberships</a>
    <a class="active" href="add_staff_login.php">Add Staff</a>
    <a href="new_add_admin.php">Add Admin</a>
    <a href="admin_dashboard.php?logout=true">Logout</a>
</div>

<div class="content">
    <section class="admin-dashboard">
        <h1>Add Staff Login</h1>

        <?php if (!empty($error)): ?>
            <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <p style="color: green;"><?php echo $success; ?></p>
        <?php endif; ?>

        <div class="form-container">
          
            <form method="POST">
                <label>Username:
                    <input type="text" name="username" required>
                </label>

                <label>Password:
                    <input type="password" name="password" required>
                </label>

                <label>Confirm Password:
                    <input type="password" name="confirm_password" required>
                </label>

                <input type="submit" value="Add Staff">
            </form>
        </div>
    </section>
</div>
</body>
</html>

<?php
$conn->close();
?>
