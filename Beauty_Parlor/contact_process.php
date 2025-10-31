<?php
$conn = new mysqli("localhost", "root", "", "beauty_parlor"); // change DB name if needed

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];


$sql = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";
if ($conn->query($sql) === TRUE) {
  echo "<script>alert('Your message has been sent! Admin will reply soon.'); window.location.href='contact.html';</script>";
} else {
  echo "Error: " . $conn->error;
}

$conn->close();
?>

