<?php
session_start();
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $user = $_POST['username'];
  $pass = $_POST['password'];

  $sql = "SELECT * FROM admin_users WHERE username='$user' AND password='$pass'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    $_SESSION['admin'] = $user;
    header("Location: dashboard.php");
  } else {
    $error = "Invalid Login!";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Login</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <h2>Admin Login</h2>
  <form method="POST">
    <label>Username</label><input type="text" name="username" required><br>
    <label>Password</label><input type="password" name="password" required><br>
    <button type="submit">Login</button>
  </form>
  <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
</body>
</html>
