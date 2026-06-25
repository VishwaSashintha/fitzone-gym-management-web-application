<?php

$conn = new mysqli("localhost", "root", "", "fitzone");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $specialty = $conn->real_escape_string($_POST['specialty']);
    $certifications = $conn->real_escape_string($_POST['certifications']);
    $photo = $_FILES['photo']['name'];
    $photoTmpName = $_FILES['photo']['tmp_name'];
    $photoDestination = 'images/' . basename($photo);

    if (!file_exists('images/')) {
        mkdir('images/', 0777, true);
    }

    if (move_uploaded_file($photoTmpName, $photoDestination)) {
        $sql = "INSERT INTO trainers (name, specialty, certifications, photo) 
                VALUES ('$name', '$specialty', '$certifications', '$photo')";
        if ($conn->query($sql)) {
            echo "<script>alert('Trainer added successfully!'); window.location.href='manage_trainers.php';</script>";
        }
    }
}

if (isset($_POST['update_trainer'])) {
    $id = $_GET['edit'];
    $name = $conn->real_escape_string($_POST['edit_name']);
    $specialty = $conn->real_escape_string($_POST['edit_specialty']);
    $certifications = $conn->real_escape_string($_POST['edit_certifications']);

    if (!empty($_FILES['edit_photo']['name'])) {
        $photo = $_FILES['edit_photo']['name'];
        $photoTmp = $_FILES['edit_photo']['tmp_name'];
        $photoPath = 'images/' . basename($photo);
        move_uploaded_file($photoTmp, $photoPath);
        $updateSql = "UPDATE trainers SET name='$name', specialty='$specialty', certifications='$certifications', photo='$photo' WHERE id=$id";
    } else {
        $updateSql = "UPDATE trainers SET name='$name', specialty='$specialty', certifications='$certifications' WHERE id=$id";
    }
    $conn->query($updateSql);
    echo "<script>alert('Trainer updated successfully!'); window.location.href='manage_trainers.php';</script>";
}

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $conn->query("DELETE FROM trainers WHERE id = $delete_id");
    echo "<script>alert('Trainer deleted successfully!'); window.location.href='manage_trainers.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Trainers</title>
    <link rel="stylesheet" href="manage_trainers.css">
    <style>
        .content {
            padding: 20px;
            flex-grow: 1;
        }
        .form-container {
            margin-bottom: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        .edit-btn {
            background-color: #FFC107;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            margin-right: 5px;
        }
        .edit-btn:hover {
            background-color: #e0a800;
        }
        .delete-btn {
            background-color: #e74c3c;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
        }
        .delete-btn:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2 class="logo">FitZone</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a class="active" href="manage_trainers.php">Manage Trainers</a>
    <a href="manage_classes.php">Manage Classes</a>
    <a href="our_fitness_classes.php">Our Fitness Classes</a>
    <a href="manage_memberships.php">Manage Memberships</a>
    <a href="add_staff_login.php">Add Staff</a>
    <a href="new_add_admin.php">Add Admin</a>
    <a href="admin_dashboard.php?logout=true">Logout</a>
</div>

<div class="content">
    <h2>Add Trainer</h2>
    <div class="form-container">
        <form action="manage_trainers.php" method="POST" enctype="multipart/form-data">
            <label>Trainer Name:</label><br>
            <input type="text" name="name" required><br><br>

            <label>Specialty:</label><br>
            <input type="text" name="specialty" required><br><br>

            <label>Certifications:</label><br>
            <input type="text" name="certifications" required><br><br>

            <label>Trainer Photo:</label><br>
            <input type="file" name="photo" required><br><br>

            <button type="submit" name="submit">Add Trainer</button>
        </form>
    </div>

    <?php
    if (isset($_GET['edit'])) {
        $edit_id = $_GET['edit'];
        $edit_result = $conn->query("SELECT * FROM trainers WHERE id = $edit_id");
        $edit_data = $edit_result->fetch_assoc();
    ?>
    <h2>Edit Trainer</h2>
    <div class="form-container">
        <form action="manage_trainers.php?edit=<?php echo $edit_id; ?>" method="POST" enctype="multipart/form-data">
            <label>Trainer Name:</label><br>
            <input type="text" name="edit_name" value="<?php echo $edit_data['name']; ?>" required><br><br>

            <label>Specialty:</label><br>
            <input type="text" name="edit_specialty" value="<?php echo $edit_data['specialty']; ?>" required><br><br>

            <label>Certifications:</label><br>
            <input type="text" name="edit_certifications" value="<?php echo $edit_data['certifications']; ?>" required><br><br>

            <label>Current Photo:</label><br>
            <img src="images/<?php echo $edit_data['photo']; ?>" width="100"><br><br>

            <label>Change Photo (optional):</label><br>
            <input type="file" name="edit_photo"><br><br>

            <button type="submit" name="update_trainer">Update Trainer</button>
        </form>
    </div>
    <?php } ?>

    <h2>Trainer List</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Specialty</th>
            <th>Certifications</th>
            <th>Photo</th>
            <th>Actions</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM trainers");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['name']}</td>
                    <td>{$row['specialty']}</td>
                    <td>{$row['certifications']}</td>
                    <td><img src='images/{$row['photo']}' width='100'></td>
                    <td>
                        <a class='edit-btn' href='manage_trainers.php?edit={$row['id']}'>Edit</a>
                        <a class='delete-btn' href='manage_trainers.php?delete={$row['id']}' onclick=\"return confirm('Are you sure you want to delete this trainer?');\">Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</div>

</body>
</html>

<?php $conn->close(); ?>
