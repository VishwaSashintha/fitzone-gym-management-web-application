<?php 
include('db.php');
include('header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainers - FitZone Fitness Center</title>
    <link rel="stylesheet" href="trainers.css">
</head>
<body>

<section class="trainers-section">
    <div class="highlight-box">
        <h1>Meet Our Trainers</h1>
    </div>

    <div class="trainer-list">
        <?php
        $sql = "SELECT * FROM trainers";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($trainer = $result->fetch_assoc()) {
                echo '<div class="trainer-item">';
                echo '<img src="images/' . htmlspecialchars($trainer['photo']) . '" alt="' . htmlspecialchars($trainer['name']) . '">';
                echo '<h2>' . htmlspecialchars($trainer['name']) . '</h2>';
                echo '<p class="specialty">' . htmlspecialchars($trainer['specialty']) . '</p>';
                echo '<p class="certifications"><strong>Certifications:</strong> ' . htmlspecialchars($trainer['certifications']) . '</p>';
                echo '</div>';
            }
        } else {
            echo '<p>No trainers found.</p>';
        }
        ?>
    </div>
</section>

</body>
</html>

<?php include('footer.php'); ?>
