<?php

$conn = new mysqli("localhost","root","","attendance");

$name = $_POST['name'];
$status = $_POST['status'];

$sql = "INSERT INTO students(name,status) VALUES('$name','$status')";

$conn->query($sql);

header("Location:index.php");

?> 