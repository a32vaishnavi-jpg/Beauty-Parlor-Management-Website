<!DOCTYPE html>
<html>
    <head>
         <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gallery | Glow Beauty Parlor</title>
</head>
<body>
<form action="view_reply.php" method="GET" style="text-align:center;">
  <input type="email" name="email" placeholder="Enter your email to check replies" required>
  <button type="submit">Check</button>
</form>
</body>
</html>
<?php
if (isset($_GET['email'])) {
  $conn = new mysqli("localhost", "root", "", "beauty_parlor");
  $email = $_GET['email'];
  $result = $conn->query("SELECT * FROM contact_messages WHERE email='$email'");

  if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' style='margin:auto;'>";
    echo "<tr><th>Message</th><th>Admin Reply</th><th>Replied On</th></tr>";
    while ($row = $result->fetch_assoc()) {
      echo "<tr>";
      echo "<td>{$row['message']}</td>";
      echo "<td>" . ($row['reply'] ?: "<em>Pending</em>") . "</td>";
      echo "<td>" . ($row['replied_at'] ?: "-") . "</td>";
      echo "</tr>";
    }
    echo "</table>";
  } else {
    echo "<p style='text-align:center;color:red;'>No messages found for this email.</p>";
  }
}
?>
