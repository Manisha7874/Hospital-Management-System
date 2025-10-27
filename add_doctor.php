<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Doctor</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Add Doctor</h2>
<form method="POST">
  <label>Name:</label>
  <input type="text" name="name" required><br>
  <label>Specialization:</label>
  <input type="text" name="specialization"><br>
  <label>Phone:</label>
  <input type="text" name="phone"><br>
  <button type="submit" name="submit">Add Doctor</button>
</form>

<?php
if (isset($_POST['submit'])) {
  $sql = "INSERT INTO doctors (name, specialization, phone)
          VALUES ('$_POST[name]', '$_POST[specialization]', '$_POST[phone]')";
  if ($conn->query($sql)) {
    echo "<p class='success'>Doctor added successfully!</p>";
  } else {
    echo "<p class='error'>Error: " . $conn->error . "</p>";
  }
}
?>
</body>
</html>
