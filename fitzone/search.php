<?php
$conn = new mysqli("localhost", "root", "", "fitzone");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <link rel="stylesheet" type="text/css" href="search.css">
</head>
<body>

<div class="container">

<?php

if (isset($_GET['query'])) {
    $search = $conn->real_escape_string($_GET['query']);

    echo "<h2>Search Results for: <em>" . htmlspecialchars($search) . "</em></h2>";


    $sql_classes = "SELECT * FROM classes WHERE class_name LIKE ? OR description LIKE ?";
    $stmt_classes = $conn->prepare($sql_classes);
    $like_search = "%" . $search . "%";
    $stmt_classes->bind_param("ss", $like_search, $like_search);
    $stmt_classes->execute();
    $result_classes = $stmt_classes->get_result();

    if ($result_classes->num_rows > 0) {
        echo "<h3>Classes</h3><div class='class-grid'>";
        while ($row = $result_classes->fetch_assoc()) {
            echo "<div class='class-card'>
                    <h2>{$row['class_name']}</h2>
                    <p>{$row['description']}</p>
                  </div>";
        }
        echo "</div>";
    }



    $sql_blogs = "SELECT * FROM blogs WHERE title LIKE ? OR content LIKE ?";
    $stmt_blogs = $conn->prepare($sql_blogs);
    $stmt_blogs->bind_param("ss", $like_search, $like_search);
    $stmt_blogs->execute();
    $result_blogs = $stmt_blogs->get_result();

    if ($result_blogs->num_rows > 0) {
        echo "<h3>Blogs</h3><div class='class-grid'>";
        while ($row = $result_blogs->fetch_assoc()) {
            echo "<div class='class-card'>
                    <h2>{$row['title']}</h2>
                    <p>" . substr($row['content'], 0, 100) . "...</p>
                  </div>";
        }
        echo "</div>";
    }

    $sql_trainers = "SELECT * FROM trainers WHERE name LIKE ? OR specialty LIKE ? OR certifications LIKE ?";
    $stmt_trainers = $conn->prepare($sql_trainers);
    $stmt_trainers->bind_param("sss", $like_search, $like_search, $like_search);
    $stmt_trainers->execute();
    $result_trainers = $stmt_trainers->get_result();

    if ($result_trainers->num_rows > 0) {
        echo "<h3>Trainers</h3><div class='class-grid'>";
        while ($row = $result_trainers->fetch_assoc()) {
            echo "<div class='class-card'>
                    <h2>{$row['name']}</h2>
                    <p>Specialty: {$row['specialty']}<br>Certifications: {$row['certifications']}</p>
                  </div>";
        }
        echo "</div>";
    }


    
    $sql_memberships = "SELECT * FROM memberships WHERE plan_name LIKE ? OR features LIKE ?";
    $stmt_memberships = $conn->prepare($sql_memberships);
    $stmt_memberships->bind_param("ss", $like_search, $like_search);
    $stmt_memberships->execute();
    $result_memberships = $stmt_memberships->get_result();

    if ($result_memberships->num_rows > 0) {
        echo "<h3>Memberships</h3><div class='class-grid'>";
        while ($row = $result_memberships->fetch_assoc()) {
            echo "<div class='class-card'>
                    <h2>{$row['plan_name']}</h2>
                    <p>Price: Rs. {$row['price']}<br>Features: {$row['features']}</p>
                  </div>";
        }
        echo "</div>";
    }

} else {
    echo "<p>Please enter a search query.</p>";
}

$conn->close();
?>

</div>

</body>
</html>
