<?php
include 'db.php';        
include 'header.php';    
?>

<link rel="stylesheet" href="classes.css">

<div class="container">
    <h1>Our Fitness Classes</h1>

    <div class="class-grid">
        <?php
        $query = "SELECT * FROM class_listings";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<div class="class-card">';
                echo '<h2>' . htmlspecialchars($row['class_name']) . '</h2>';
                echo '<p>' . htmlspecialchars($row['description']) . '</p>';
                echo '</div>';
            }
        } else {
            echo "<p>No classes available at the moment.</p>";
        }
        ?>
    </div>

    <div class="book-section">
        <a href="customerlogin.php" class="book-btn">Book a Class</a>
    </div>
</div>

<?php include 'footer.php'; ?>
