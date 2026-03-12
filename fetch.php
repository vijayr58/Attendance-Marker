<?php

$conn = new mysqli("localhost","root","","attendance");

$sql = "SELECT * FROM students ORDER BY id DESC";

$result = $conn->query($sql);

while($row = $result->fetch_assoc())
{
echo "<p>".$row['name']." - ".$row['status']."</p>";
}

?>