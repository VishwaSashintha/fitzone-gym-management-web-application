<?php
require 'db.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name'] ?? '');
    $dob = mysqli_real_escape_string($conn, $_POST['dob'] ?? '');
    $phone_input = $_POST['phone'] ?? '';
    $phone = '+94' . $phone_input;


    if (empty($username) || empty($password) || empty($email) || empty($full_name) || empty($dob) || empty($phone_input)) {
        $errors[] = "All fields are required.";
    } elseif (!preg_match('/^\d{9}$/', $phone_input)) {
        $errors[] = "Phone number must be exactly 9 digits after +94.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }


    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO customers (username, password, email, full_name, dob, phone) 
                VALUES ('$username', '$hashedPassword', '$email', '$full_name', '$dob', '$phone')";

        if ($conn->query($sql) === TRUE) {
            $success = "Registration successful!";
        } else {
            $errors[] = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Sign Up</title>
    <link rel="stylesheet" href="customer_signup.css">
</head>
<body>
    <div class="login-container">
        <h2>Customer Sign Up</h2>

        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php elseif ($success): ?>
            <div class="success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="full_name" placeholder="Full Name" required>
            <label>Date of Birth</label>
            <input type="date" name="dob" required>
            <label>Phone Number</label>
            <div class="phone-group">
                <span class="country-code">+94</span>
                <input type="text" name="phone" maxlength="9" pattern="\d{9}" title="Enter 9 digit phone number" required>
            </div>
            <button type="submit">Sign Up</button>
        </form>

        <div class="link-buttons">
            <a href="index.php" class="link-button">Back to Home</a>
            <a href="customerlogin.php" class="link-button">Already have an account? Log In</a>
        </div>
    </div>
</body>
</html>
