<?php
session_start();
if(!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <header>
    <h1>Admin Dashboard</h1>
    <nav>
      <a href="view_bookings.php">View Bookings</a>
      <a href="payments.php">Payments</a>
      <a href="messages.php">Messages</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>

  <section style="text-align:center;padding:40px;">
    <h2>Welcome, <?php echo $_SESSION['admin']; ?> 👑</h2>
    <p>Manage all your customer bookings, payments, and messages here.</p>
  </section>
</body>
</html>
