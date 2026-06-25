<?php
session_start();
include('db.php'); 

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

   
    if (empty($username) || empty($password)) {
        $error = "Username and password are required.";
    } else {
      
        $username = mysqli_real_escape_string($conn, $username);

        
        $sql = "SELECT * FROM customers WHERE username = '$username'";
        $result = $conn->query($sql);

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

           
            if (password_verify($password, $user['password'])) {
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = 'customer';
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid username or password.";
            }
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login</title>
    <link rel="stylesheet" href="customerlogin.css">
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>

        <?php if (!empty($error)) { ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <form action="customerlogin.php" method="POST">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" required placeholder="Enter Username">

            <label for="password">Password</label>
            <input type="password" name="password" id="password" required placeholder="Enter Password">

            <button type="submit">Login</button>
        </form>

        <div class="link-buttons">
            <a href="index.php" class="link-button">Back to Home</a>
            <a href="customer_signup.php" class="link-button">Don’t have an account? Sign Up</a>
        </div>
    </div>
</body>
</html>
