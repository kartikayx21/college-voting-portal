<?php
include 'db.php';
session_start();

// Handle admin logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// Handle admin login
if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM admin WHERE username='$user' AND password='$pass'");
    if (mysqli_num_rows($res) > 0) {
        $_SESSION['admin'] = $user;
    } else {
        $error = "Invalid Admin Login!";
    }
}

// Add candidate
if (isset($_POST['add']) && isset($_SESSION['admin'])) {
    $cname = $_POST['cname'];
    $photo = $_FILES['cphoto']['name'];
    $target = "uploads/" . basename($photo);

    if (!is_dir("uploads")) {
        mkdir("uploads");
    }

    if (move_uploaded_file($_FILES['cphoto']['tmp_name'], $target)) {
        mysqli_query($conn, "INSERT INTO candidates (name, photo) VALUES ('$cname','$photo')");
        $msg = "Candidate Added!";
    } else {
        $error = "Error uploading photo!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin - College Voting</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="container">
    <div class="topbar">
        <h2>Admin Panel</h2>
        <?php if (isset($_SESSION['admin'])): ?>
            <a href="admin.php?logout=1">Logout</a>
        <?php endif; ?>
    </div>

    <?php if (!isset($_SESSION['admin'])): ?>
        <!-- Admin Login -->
        <div class="card">
            <form method="POST" class="form">
                <h2>Admin Login</h2>
                <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
                <input type="text" name="username" placeholder="Username" required><br>
                <input type="password" name="password" placeholder="Password" required><br>
                <button type="submit" name="login">Login</button>
            </form>
        </div>

    <?php else: ?>
        <!-- Admin Dashboard -->
        <h2>Welcome Admin</h2>
        <?php if (!empty($msg)) echo "<p style='color:green;'>$msg</p>"; ?>
        <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <div class="card">
            <form method="POST" enctype="multipart/form-data" class="form">
                <input type="text" name="cname" placeholder="Candidate Name" required><br>
                <input type="file" name="cphoto" accept="image/*" required><br>
                <button type="submit" name="add">Add Candidate</button>
            </form>
        </div>

        <h3>Current Candidates</h3>
        <div class="grid">
        <?php
        $candidates = mysqli_query($conn, "SELECT * FROM candidates");
        while ($row = mysqli_fetch_assoc($candidates)) {
            echo "<div class='candidate-card'>
                    <img src='uploads/".$row['photo']."' width='100'><br>
                    <b>".$row['name']."</b>
                  </div>";
        }
        ?>
        </div>

        <br><a href="result.php">View Results</a>
    <?php endif; ?>
</div>

</body>
</html>
