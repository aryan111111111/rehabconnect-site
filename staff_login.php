<?php
session_start();

// Hardcoded credentials for demo
$correct_user = "admin";
// hash generated using: password_hash("admin123", PASSWORD_DEFAULT);
$correct_pass_hash = '$2y$10$z8G2pztUB3BRuvRZsOW4wu5RQ5c4HFTtZ9gVxwFAP5PjQ7j2LHwla';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $correct_user && password_verify($password, $correct_pass_hash)) {
        $_SESSION['staff_logged_in'] = true;
        $_SESSION['staff_username'] = $username;
        header("Location: staff-dashboard.php");
        exit();
    } else {
        $error = " Invalid username or password";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
  <title>Staff Login - RehabConnect</title>
  <style>
    body {font-family: Arial; background:#f4f6f9; display:flex; justify-content:center; align-items:center; height:100vh;}
    .box {background:#fff; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); width:300px;}
    h2 {text-align:center; color:#027cbe;}
    input, button {width:100%; padding:10px; margin:8px 0;}
    button {background:#027cbe; color:#fff; border:none; cursor:pointer;}
    button:hover {background:#029ce9;}
    .error {color:red; text-align:center;}
  </style>
</head>
<body>
  <div class="box">
    <h2>Staff Login</h2>
    <?php if (isset($error)): ?>
      <p class="error"><?= $error ?></p>
    <?php endif; ?>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>
