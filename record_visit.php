<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Record Visit</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Record Patient Visit</h2>
<form method="POST">
  <label>Patient ID:</label>
  <input type="number" name="patient_id" required><br>
  <label>Doctor ID:</label>
  <input type="number" name="doctor_id" required><br>
  <label>Date:</label>
  <input type="date" name="visit_date" required><br>
  <label>Diagnosis:</label>
  <input type="text" name="diagnosis"><br>
  <label>Treatment:</label>
  <input type="text" name="treatment"><br>
  <button type="submit" name="submit">Record Visit</button>
</form>

<?php
if (isset($_POST['submit'])) {
  $sql = "INSERT INTO visits (patient_id, doctor_id, visit_date, diagnosis, treatment)
          VALUES ('$_POST[patient_id]', '$_POST[doctor_id]', '$_POST[visit_date]', '$_POST[diagnosis]', '$_POST[treatment]')";
  if ($conn->query($sql)) {
    echo "<p class='success'>Visit recorded successfully!</p>";
  } else {
    echo "<p class='error'>Error: " . $conn->error . "</p>";
  }
}
?>
</body>
</html>
