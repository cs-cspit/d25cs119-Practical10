<?php
session_start();

$timeout_duration = 10;

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
  
    if (time() - $_SESSION['last_activity'] > $timeout_duration) {
        session_unset();
        session_destroy();
        header("Location: login.php?msg=Session expired, please login again.");
        exit;
    } else {
        $_SESSION['last_activity'] = time();
        header("Location: dashboard.php");
        exit;
    }
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = htmlspecialchars(trim($_POST["id"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $password = htmlspecialchars(trim($_POST["password"]));


    $valid_id = "user123";
    $valid_email = "user@example.com";
    $valid_pass = "12345";

    if ($id === $valid_id && $email === $valid_email && $password === $valid_pass) {
        $_SESSION["loggedin"] = true;
        $_SESSION["id"] = $id;
        $_SESSION["email"] = $email;
        $_SESSION["last_activity"] = time();
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid ID, Email, or Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #a1c4fd, #c2e9fb);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .container {
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
      width: 350px;
      text-align: center;
    }
    h2 { margin-bottom: 20px; }
    input {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    button {
      width: 100%;
      padding: 10px;
      background: #6a9dfd;
      border: none;
      border-radius: 6px;
      color: white;
      font-size: 16px;
      cursor: pointer;
      margin-top: 10px;
    }
    button:hover { background: #4a7be0; }
    .error { color: red; font-weight: bold; }
    .msg { color: green; font-weight: bold; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Login</h2>
    <?php if (!empty($error)): ?>
      <p class="error"><?= $error ?></p>
    <?php endif; ?>
    <?php if (isset($_GET['msg'])): ?>
      <p class="msg"><?= htmlspecialchars($_GET['msg']) ?></p>
    <?php endif; ?>
    <form method="POST" action="">
      <input type="text" name="id" placeholder="Enter User ID" required>
      <input type="email" name="email" placeholder="Enter Email" required>
      <input type="password" name="password" placeholder="Enter Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>
