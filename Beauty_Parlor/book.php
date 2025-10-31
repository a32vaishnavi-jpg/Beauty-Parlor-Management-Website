<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    // Redirect non-logged-in users to login page
    echo "<script>alert('Please login to book an appointment.'); window.location='login.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Appointment | Glow Beauty Parlor</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <h1>Book Appointment</h1>
  </header>

  <section class="form-section">
    <form action="save_booking.php" method="POST">
      <label>Name:</label>
      <input type="text" name="name" required><br>

      <label>Phone:</label>
      <input type="text" name="phone" required><br>

      <label>Email:</label>
      <input type="email" name="email" required><br>

      <label>Service:</label>
      <select name="service">
        <option>Facial</option>
        <option>Haircut</option>
        <option>Manicure</option>
        <option>Pedicure</option>
        <option>Spa</option>
      </select><br>

      <label>Date:</label>
      <input type="date" name="date" required><br>

      <button type="submit">Submit</button>
    </form>
  </section>
</body>
</html>
