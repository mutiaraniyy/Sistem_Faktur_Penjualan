<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $mysqli->real_escape_string($_POST['username']);
    $password = md5($_POST['password']);

    $query = $mysqli->query("SELECT * FROM user WHERE username='$username' AND password='$password'");
    if ($query->num_rows > 0) {
        $user = $query->fetch_assoc();
        $_SESSION['user'] = $user;
        header('Location: index.php');
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login - Sistem Faktur</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">
  <div class="login-container">
    <h2>Login Sistem Faktur</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Masuk</button>
    </form>
  </div>
</body>
</html>
