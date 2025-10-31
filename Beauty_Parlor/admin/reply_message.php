<?php
session_start();
include("db.php");
if(!isset($_SESSION['admin'])) header("Location: login.php");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM contact_messages WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Reply to Message</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<h2>Reply to: <?php echo $row['name']; ?> (<?php echo $row['email']; ?>)</h2>
<p><b>Message:</b> <?php echo $row['message']; ?></p>

<form method="POST">
  <label>Your Reply:</label><br>
  <textarea name="reply" rows="5" cols="50" required></textarea><br>
  <button type="submit">Send Reply</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $reply = $_POST['reply'];
  $admin = $_SESSION['admin'];
  $time = date("Y-m-d H:i:s");

  $sql = "UPDATE contact_messages SET reply='$reply', replied_by='$admin', replied_at='$time' WHERE id=$id";
  if($conn->query($sql)) {
    echo "<p style='color:green;'>Reply sent successfully!</p>";
    echo "<a href='messages.php'>Back to Messages</a>";
  }
}
?>
</body>
</html>
