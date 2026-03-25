<?php
include 'db.php';
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['student_id'];
$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id=$id"));

if ($student['has_voted'] == 1) {
    echo "<h2 style='text-align:center;margin-top:50px;'>You have already voted! <a href='result.php'>View Results</a></h2>";
    exit;
}

if (isset($_POST['vote'])) {
    $candidate_id = $_POST['candidate'];
    mysqli_query($conn, "UPDATE candidates SET votes = votes+1 WHERE id=$candidate_id");
    mysqli_query($conn, "UPDATE students SET has_voted=1 WHERE id=$id");
    echo '
<!DOCTYPE html>
<html>
<head>
<meta http-equiv="refresh" content="3;url=result.php">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap" rel="stylesheet">
<style>
body {
  background: linear-gradient(135deg, #2b5876, #4e4376);
  color: #fff;
  font-family: "Poppins", sans-serif;
  text-align: center;
  margin-top: 15%;
}
.success-box {
  background: rgba(255,255,255,0.15);
  border-radius: 15px;
  padding: 40px;
  display: inline-block;
  box-shadow: 0 10px 20px rgba(0,0,0,0.3);
}
.checkmark {
  font-size: 50px;
  color: #7CFC00;
  animation: pop 0.5s ease-in-out;
}
@keyframes pop {
  from { transform: scale(0); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}
</style>
</head>
<body>
  <div class="success-box">
    <div class="checkmark">✅</div>
    <h2>Vote Recorded Successfully!</h2>
    <p>Redirecting you to results...</p>
  </div>
</body>
</html>
';

    exit;
}

$candidates = mysqli_query($conn, "SELECT * FROM candidates");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Vote - College Voting</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
	    background:white;
            display: flex;
            flex-direction: column;
            align-items: center;
            background: linear-gradient(135deg, #2b5876, #4e4376);
            color: #fff;
            min-height: 100vh;
            padding: 40px;
        }

        h2 {
            margin-bottom: 30px;
            text-align: center;
            color: #fff;
        }

        form.grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            width: 100%;
            max-width: 900px;
        }

     .candidate-card {
    color: #333; /* Fixes the text color */
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    transition: transform 0.2s, box-shadow 0.2s;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.candidate-card span {
    font-weight: 500;
    color: #333; /* ensures candidate name is visible */
    margin-top: 5px;
    font-size: 16px;
}

        .candidate-card:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        .candidate-card img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
            border: 3px solid #4e4376;
        }

        .candidate-card input[type="radio"] {
            margin-top: 10px;
            transform: scale(1.2);
            accent-color: #2575fc;
        }

        .candidate-card label {
            font-weight: 500;
            color: #333;
            margin-top: 5px;
        }

        button[name="vote"] {
            grid-column: 1 / -1;
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        button[name="vote"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>
<h2>Welcome <?php echo $student['name']; ?>, Cast Your Vote</h2>
<form method="POST" class="grid">
    <?php while ($row = mysqli_fetch_assoc($candidates)) { ?>
        <label class="candidate-card">
            <img src="uploads/<?php echo $row['photo']; ?>" alt="<?php echo $row['name']; ?>">
            <span><?php echo $row['name']; ?></span>
            <input type="radio" name="candidate" value="<?php echo $row['id']; ?>" required>
        </label>
    <?php } ?>
    <button type="submit" name="vote">Submit Vote</button>
</form>
</body>
</html>
