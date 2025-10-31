<?php
$conn = new mysqli("localhost", "root", "", "beauty_parlor");

if (isset($_POST['reply'])) {
  $id = $_POST['id'];
  $reply = $_POST['reply_text'];
  $sql = "UPDATE contact_messages SET reply='$reply', replied_at=NOW() WHERE id=$id";
  $conn->query($sql);
  echo "<script>alert('Reply sent successfully!');</script>";
}

$result = $conn->query("SELECT * FROM contact_messages ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Replies</title>
  <style>
    table { border-collapse: collapse; width: 90%; margin: 20px auto; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
    textarea { width: 100%; height: 60px; }
  </style>
</head>
<body>
  <h2 align="center">User Messages</h2>
  <table>
    <tr>
      <th>Name</th>
      <th>Email</th>
      <th>Message</th>
      <th>Reply</th>
      <th>Action</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= $row['name'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['message'] ?></td>
        <td><?= $row['reply'] ?: "<em>No reply yet</em>" ?></td>
        <td>
          <form method="POST">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <textarea name="reply_text"><?= $row['reply'] ?></textarea>
            <button type="submit" name="reply">Send Reply</button>
          </form>
        </td>
      </tr>
    <?php } ?>
  </table>
  <p style="text-align:center;">
  <a href="admin/admin_reply.php">Admin Login / Reply Panel</a>
</p>

</body>
</html>
