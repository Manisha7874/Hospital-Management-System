<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Patient</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Add Patient</h2>
<form method="POST">
  <label>Name:</label>
  <input type="text" name="name" required><br>
  <label>Age:</label>
  <input type="number" name="age" required><br>
  <label>Gender:</label>
  <select name="gender">
    <option>Male</option>
    <option>Female</option>
    <option>Other</option>
  </select><br>
  <label>Phone:</label>
  <input type="text" name="phone"><br>
  <label>Address:</label>
  <input type="text" name="address"><br>
  <button type="submit" name="submit">Add Patient</button>
</form>

<?php
if (isset($_POST['submit'])) {
  $sql = "INSERT INTO patients (name, age, gender, phone, address)
          VALUES ('$_POST[name]', '$_POST[age]', '$_POST[gender]', '$_POST[phone]', '$_POST[address]')";
  if ($conn->query($sql)) {
    echo "<p class='success'>Patient added successfully!</p>";
  } else {
    echo "<p class='error'>Error: " . $conn->error . "</p>";
  }
}
?>
</body>
</html>
