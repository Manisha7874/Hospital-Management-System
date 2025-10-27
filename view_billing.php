<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html>
<head>
  <title>View Billing</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Billing Details</h2>
<table>
  <tr>
    <th>Bill ID</th>
    <th>Patient</th>
    <th>Total Amount</th>
    <th>Status</th>
  </tr>

<?php
$sql = "SELECT b.bill_id, p.name AS patient, b.total_amount, b.payment_status
        FROM bills b
        JOIN patients p ON b.patient_id=p.patient_id";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
  echo "<tr>
          <td>{$row['bill_id']}</td>
          <td>{$row['patient']}</td>
          <td>₹{$row['total_amount']}</td>
          <td>{$row['payment_status']}</td>
        </tr>";
}
?>
</table>
</body>
</html>
