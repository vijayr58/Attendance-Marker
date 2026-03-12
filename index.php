<!DOCTYPE html>
<html>
<head>
<title>Attendance Marker</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Attendance Marker</h2>

<form action="add.php" method="POST">

<input type="text" name="name" placeholder="Student Name" required>

<select name="status">
<option value="Present">Present</option>
<option value="Absent">Absent</option>
</select>

<button type="submit">Mark Attendance</button>

</form>

<hr>

<h3>Attendance List</h3>

<?php include "fetch.php"; ?>

</div>

</body>
</html>