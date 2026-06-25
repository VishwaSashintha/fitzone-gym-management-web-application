<?php
session_start();


if (isset($_SESSION['role']) && $_SESSION['role'] === 'staff') {
    header("Location: staff_dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include('../db.php'); 

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM staff WHERE username = ? AND role = 'staff'");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();


    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['role'] = 'staff';
        $_SESSION['username'] = $username;
        header("Location: staff_dashboard.php");
        exit;
    } else {
        $error = "Invalid staff credentials.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login - FitZone Fitness Center</title>
    <link rel="stylesheet" href="staff_login.css">
</head>
<body>
    <section class="login-form">
        <h2>Staff Login</h2>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <a href="administration.php" class="back-button">← Back</a>

        <?php if (isset($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>
    </section>
</body>
</html>
