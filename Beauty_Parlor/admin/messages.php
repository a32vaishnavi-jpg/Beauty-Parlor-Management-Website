<?php
session_start();
include("db.php");
if(!isset($_SESSION['admin'])) header("Location: login.php");

$result = $conn->query("SELECT * FROM contact_messages ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Messages</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header><h1>Customer Messages</h1></header>

<table border="1" cellpadding="10" style="margin:auto">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Message</th><th>Reply</th><th>Action</th></tr>
<?php
while($row=$result->fetch_assoc()) {
  echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['name']}</td>
    <td>{$row['email']}</td>
    <td>{$row['message']}</td>
    <td>".($row['reply'] ? $row['reply'] : "<i>No reply yet</i>")."</td>
    <td><a href='reply_message.php?id={$row['id']}'>Reply</a></td>
  </tr>";
}
?>
</table>
</body>
</html>
