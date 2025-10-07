<?php
session_start();
$timeout_duration = 10;

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: login.php?msg=Please login first.");
    exit;
}


if (time() - $_SESSION['last_activity'] > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: login.php?msg=Session expired, please login again.");
    exit;
} else {
    $_SESSION['last_activity'] = time();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #ff9a9e, #fad0c4);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .container {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    a {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background: #ff6f61;
      color: white;
      text-decoration: none;
      border-radius: 6px;
    }
    a:hover { background: #e05549; }
    .timer { margin-top: 15px; font-weight: bold; color: red; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Welcome, <?= $_SESSION["id"]; ?> 🎉</h2>
    <p>Email: <?= $_SESSION["email"]; ?></p>
    <p>This is your protected dashboard.</p>
    <a href="logout.php">Logout</a>
    <p class="timer">You will be logged out in <span id="countdown">10</span> seconds.</p>
  </div>

  <script>
  
    let timeLeft = 10;
    let countdownElem = document.getElementById("countdown");

    let timer = setInterval(function() {
      timeLeft--;
      countdownElem.textContent = timeLeft;
      if (timeLeft <= 0) {
        clearInterval(timer);
        alert("Session expired! You will be logged out.");
        window.location.href = "logout.php";
      }
    }, 1000);
  </script>
</body>
</html>
