<?php
session_start();
include("db.php");
if(!isset($_SESSION['admin'])) header("Location: login.php");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Payments</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header><h1>Record Payment</h1></header>

<section>
  <form method="POST">
    <label>Customer Name:</label>
    <input type="text" name="customer_name" required><br>

    <label>Service:</label>
    <input type="text" name="service" required><br>

    <label>Payment Mode:</label>
    <select name="mode">
      <option>Cash</option>
      <option>Card</option>
      <option>UPI</option>
    </select><br>

    <label>Amount:</label>
    <input type="number" step="0.01" name="amount" required><br>

    <label>Date:</label>
    <input type="date" name="date" required><br>

    <label>Remarks:</label>
    <input type="text" name="remarks"><br>

    <button type="submit">Save Payment</button>
  </form>
</section>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $n = $_POST['customer_name'];
  $s = $_POST['service'];
  $m = $_POST['mode'];
  $a = $_POST['amount'];
  $d = $_POST['date'];
  $r = $_POST['remarks'];

  $sql = "INSERT INTO payments (customer_name, service, mode, amount, date, remarks)
          VALUES ('$n','$s','$m','$a','$d','$r')";
  if($conn->query($sql)) echo "<p style='color:green;text-align:center;'>Payment added successfully!</p>";
}

$res = $conn->query("SELECT * FROM payments ORDER BY id DESC");
echo "<h2 style='text-align:center;'>All Payments</h2>";
echo "<table border='1' cellpadding='10' style='margin:auto'>
<tr><th>ID</th><th>Customer</th><th>Service</th><th>Mode</th><th>Amount</th><th>Date</th><th>Remarks</th></tr>";
while($row=$res->fetch_assoc()) {
  echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['customer_name']}</td>
    <td>{$row['service']}</td>
    <td>{$row['mode']}</td>
    <td>{$row['amount']}</td>
    <td>{$row['date']}</td>
    <td>{$row['remarks']}</td>
  </tr>";
}
echo "</table>";
?>
</body>
</html>
