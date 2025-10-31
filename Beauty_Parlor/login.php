<?php
session_start();
$conn = new mysqli("localhost", "root", "", "beauty_parlor");

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            echo "<script>alert('Login successful!'); window.location='user_dashboard.php';</script>";
        } else {
            echo "<script>alert('Invalid password!');</script>";
        }
    } else {
        echo "<script>alert('No user found with that email!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <style>
        body { font-family: Arial; background: #fffaf7; text-align: center; }
        form { display: inline-block; margin-top: 60px; padding: 30px; border: 1px solid #ccc; border-radius: 15px; }
        input { margin: 10px; padding: 10px; width: 250px; border-radius: 8px; border: 1px solid #ccc; }
        button { padding: 10px 20px; background-color: #f08bb4; border: none; border-radius: 8px; color: white; }
    </style>
</head>
<body>
    <h2>User Login</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Email Address" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login">Login</button>
        <p>Don’t have an account? <a href="register.php">Register here</a></p>
    </form>
</body>
</html>
