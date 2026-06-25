<?php
include 'db.php';        
include 'header.php';    


$sql = "SELECT * FROM memberships"; 
$result = $conn->query($sql);
?>

<link rel="stylesheet" href="membership.css">

<div class="container">
    <h1>Choose Your Membership</h1>

    <div class="membership-grid">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="membership-card">
                <h2><?php echo htmlspecialchars($row['plan_name']); ?></h2>
                <p><?php echo htmlspecialchars($row['features']); ?></p>
                <p><strong>LKR <?php echo number_format($row['price'], 2); ?>/month</strong></p>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
