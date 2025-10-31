<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "beauty_parlor";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to save your booking.'); window.location='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id']; 

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$service = $_POST['service'];
$date = $_POST['date'];

$sql = "INSERT INTO bookings (user_id,name, phone, email, service, date) 
        VALUES ('$user_id','$name', '$phone', '$email', '$service', '$date')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>Appointment booked successfully!</h2>";
    echo "<a href='index.html'>Go Home</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}



$conn->close();
?>
