<?php
session_start();
include('db.php');

if (!isset($_SESSION['username'])) {
    header("Location: customerlogin.php");
    exit;
}

$username = $_SESSION['username'];
$message = "";


$sql = "SELECT c.*, m.plan_name, m.price, m.features FROM customers c
        LEFT JOIN memberships m ON c.membership_id = m.id
        WHERE c.username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['membership_id'])) {
    $membership_id = $_POST['membership_id'];

    
    $update = $conn->prepare("UPDATE customers SET membership_id = ? WHERE username = ?");
    $update->bind_param("is", $membership_id, $username);
    $update->execute();
    $message = "Your membership plan has been updated.";
}


$sql_plans = "SELECT * FROM memberships";
$result_plans = $conn->query($sql_plans);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Plans - FitZone</title>
    <link rel="stylesheet" href="my_plans.css">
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

<section class="plans">
    <h1>My Membership Plan</h1>

    <?php if ($message): ?>
        <div class="success"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="current-plan">
        <h2>Your Current Plan: <?php echo htmlspecialchars($user['plan_name']); ?></h2>
        <p><strong>Price:</strong> LKR<?php echo htmlspecialchars($user['price']); ?> per month</p>
        <p><strong>Features:</strong> <?php echo nl2br(htmlspecialchars($user['features'])); ?></p>
    </div>

    <div class="change-plan">
        <h2>Change Your Plan</h2>
        <form method="POST">
            <label for="membership_id">Select a New Plan:</label>
            <select name="membership_id" id="membership_id" required>
                <?php while ($plan = $result_plans->fetch_assoc()): ?>
                    <option value="<?php echo $plan['id']; ?>" 
                        <?php echo ($user['membership_id'] == $plan['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($plan['plan_name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn">Update Plan</button>
        </form>
    </div>
</section>

<footer>
    <p>&copy; 2025 FitZone Fitness Center. All rights reserved.</p>
</footer>

</body>
</html>
