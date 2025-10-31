<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <style>
        body { font-family: Arial; background: #fffaf7; text-align: center; }
        a { text-decoration: none; color: #f08bb4; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
    <p>You are now logged in. You can book your appointment below:</p>
    <a href="book.php">Book Appointment</a><br><br>
    <a href="logout.php">Logout</a>
</body>
</html>
