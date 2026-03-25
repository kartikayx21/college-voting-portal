<?php
include 'db.php';
session_start();

$message = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM students WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['student_id'] = $user['id'];
            $_SESSION['student_name'] = $user['name'];
            header("Location: vote.php"); // redirect after login
            exit;
        } else {
            $message = "Invalid Password!";
        }
    } else {
        $message = "Email not registered!";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login - College Voting</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Student Login</h2>
    <div class="card">
        <form method="POST" class="form">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        <?php if($message != "") { echo "<p class='notice err'>$message</p>"; } ?>
        <p style="margin-top: 15px;">Don't have an account? <a href="register.php">Register Here</a></p>
    </div>
</div>
</body>
</html>
