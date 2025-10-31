<?php
session_start();
$conn = new mysqli("localhost", "root", "", "beauty_parlor");

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        echo "<script>alert('Email already registered. Please login instead.'); window.location='login.php';</script>";
    } else {
        $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
        if ($conn->query($sql)) {
            echo "<script>alert('Registration successful! Please login now.'); window.location='login.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body { font-family: Arial; background: #fffaf7; text-align: center; }
        form { display: inline-block; margin-top: 60px; padding: 30px; border: 1px solid #ccc; border-radius: 15px; }
        input { margin: 10px; padding: 10px; width: 250px; border-radius: 8px; border: 1px solid #ccc; }
        button { padding: 10px 20px; background-color: #f08bb4; border: none; border-radius: 8px; color: white; }
    </style>
</head>
<body>
    <h2>Create Your Account</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email Address" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="register">Register</button>
        <p>Already registered? <a href="login.php">Login here</a></p>
    </form>
</body>
</html>
