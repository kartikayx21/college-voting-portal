<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Voting Results | College Voting System</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #2b5876, #4e4376);
      color: #fff;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 40px;
    }

    .container {
      width: 100%;
      max-width: 1100px;
      background: rgba(255,255,255,0.05);
      border-radius: 16px;
      padding: 40px;
      box-shadow: 0 12px 30px rgba(0,0,0,0.3);
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 40px;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .logo {
      width: 45px;
      height: 45px;
      border-radius: 10px;
      background: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #4e4376;
      font-weight: 700;
    }

    h1 {
      font-size: 1.3rem;
      color: #fff;
    }

    nav a {
      color: #fff;
      text-decoration: none;
      margin-left: 25px;
      font-weight: 600;
      transition: 0.3s;
    }

    nav a:hover {
      color: #ffd369;
    }

    h2 {
      text-align: center;
      font-size: 2rem;
      color: #fff;
      margin-bottom: 30px;
    }

    .grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
    }

    .candidate-card {
      background: #ffffff;
      color: #222;
      border-radius: 14px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      padding: 25px;
      width: 240px;
      text-align: center;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .candidate-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.25);
    }

    .candidate-card img {
      width: 110px;
      height: 110px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 15px;
      border: 3px solid #4e4376;
    }

    .candidate-card b {
      display: block;
      font-size: 1.1rem;
      color: #2b5876;
      margin-bottom: 8px;
    }

    .candidate-card span {
      font-size: 0.95rem;
      color: #444;
      font-weight: 600;
    }

    .winner {
      border: 3px solid #ffd369;
      background: linear-gradient(135deg, #fffde7, #fff9c4);
      box-shadow: 0 10px 30px rgba(255, 211, 105, 0.3);
    }

    footer {
      text-align: center;
      color: rgba(255,255,255,0.8);
      font-size: 0.9rem;
      margin-top: 50px;
    }

    @media (max-width: 768px) {
      .grid { flex-direction: column; align-items: center; }
      .candidate-card { width: 80%; }
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Header -->
    <header>
      <div class="brand">
        <div class="logo">CV</div>
        <h1>College Voting System</h1>
      </div>
      <nav>
        <a href="index.html">Home</a>
        <a href="admin.php">Admin</a>
      </nav>
    </header>

    <h2>Voting Results</h2>

    <div class="grid">
      <?php
      $res = mysqli_query($conn, "SELECT * FROM candidates ORDER BY votes DESC");
      $rank = 0;
      while ($row = mysqli_fetch_assoc($res)) {
          $rank++;
          $class = ($rank == 1) ? "candidate-card winner" : "candidate-card";
          echo "
          <div class='$class'>
            <img src='uploads/".$row['photo']."' alt='".$row['name']."'>
            <b>".$row['name']."</b>
            <span>Votes: ".$row['votes']."</span>
          </div>";
      }
      ?>
    </div>

    <footer>
      &copy; 2025 College Voting System. All rights reserved.
    </footer>
  </div>
</body>
</html>


