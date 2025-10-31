<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "beauty_parlor";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$result = $conn->query("SELECT * FROM bookings");

echo "<h2>Customer Appointments</h2>";
echo "<table border='1' cellpadding='10'>
<tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Service</th><th>Date</th></tr>";

while($row = $result->fetch_assoc()) {
  echo "<tr>
          <td>{$row['user_id']}</td>
          <td>{$row['name']}</td>
          <td>{$row['phone']}</td>
          <td>{$row['email']}</td>
          <td>{$row['service']}</td>
          <td>{$row['date']}</td>
        </tr>";
}

echo "</table>";

$conn->close();
?>
