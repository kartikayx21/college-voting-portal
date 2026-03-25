<?php
include 'db.php';

$message = "";

if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($name) && !empty($email) && !empty($password)) {
        // Hash the password securely
        $pass_hashed = password_hash($password, PASSWORD_BCRYPT);

        // Prepared statement to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO students (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $pass_hashed);

        if ($stmt->execute()) {
            $message = "Registration Successful. <a href='login.php'>Login Here</a>";
        } else {
            $message = "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $message = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register - College Voting</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
    <h2>Student Register</h2>
    <div class="card">
        <form method="POST" class="form">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register">Register</button>
        </form>
        <?php if($message != "") { echo "<p class='notice ok'>$message</p>"; } ?>
    </div>
</div>

</body>
</html>
