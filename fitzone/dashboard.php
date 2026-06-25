<?php
session_start();
include('db.php');

if (!isset($_SESSION['username'])) {
    header("Location: customerlogin.php");
    exit;
}

$username = $_SESSION['username'];
$message = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $dob = $_POST['dob'];
    $phone = $_POST['phone'];

    $update = $conn->prepare("UPDATE customers SET full_name = ?, email = ?, dob = ?, phone = ? WHERE username = ?");
    $update->bind_param("sssss", $full_name, $email, $dob, $phone, $username);
    $update->execute();
    $message = "Your details have been updated.";
}


$sql = "SELECT * FROM customers WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard - FitZone</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
<header>
<nav>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="my_plans.php">My Plans</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

</header>

<section class="dashboard">
    <h1>Welcome, <?php echo htmlspecialchars($user['full_name']); ?> 👋</h1>
    <p>Your fitness journey begins here. View your profile, manage bookings, and more.</p>

    <?php if ($message): ?>
        <div class="success"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="user-info">
        <h2>Your Details</h2>
        <form method="POST">
            <table>
                <tr>
                    <th>Field</th>
                    <th>Information</th>
                </tr>
                <tr>
                    <td>Full Name</td>
                    <td><input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required></td>
                </tr>
                <tr>
                    <td>Date of Birth</td>
                    <td><input type="date" name="dob" value="<?php echo htmlspecialchars($user['dob']); ?>" required></td>
                </tr>
                <tr>
                    <td>Phone</td>
                    <td><input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required></td>
                </tr>
                <tr>
                    <td>Username</td>
                    <td><input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled></td>
                </tr>
            </table>
            <button type="submit" class="btn">Update Details</button>
        </form>
    </div>
</section>

<footer>
    <p>&copy; 2025 FitZone Fitness Center. All rights reserved.</p>
</footer>
</body>
</html>
