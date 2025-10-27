<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html>
<head>
  <title>View Appointments</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Appointments List</h2>
<table>
  <tr>
    <th>Visit ID</th>
    <th>Patient</th>
    <th>Doctor</th>
    <th>Date</th>
    <th>Status</th>
  </tr>

<?php
$sql = "SELECT v.visit_id, p.name AS patient, d.name AS doctor, v.visit_date, v.status
        FROM visits v
        JOIN patients p ON v.patient_id=p.patient_id
        JOIN doctors d ON v.doctor_id=d.doctor_id";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
  echo "<tr>
          <td>{$row['visit_id']}</td>
          <td>{$row['patient']}</td>
          <td>{$row['doctor']}</td>
          <td>{$row['visit_date']}</td>
          <td>{$row['status']}</td>
        </tr>";
}
?>
</table>
</body>
</html>
