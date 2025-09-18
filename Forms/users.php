<?php
include 'db.php';

$result = $conn->query("SELECT name, email FROM users ORDER BY name ASC");

echo "<h2>Registered Users</h2>";
$i = 1;
while ($row = $result->fetch_assoc()) {
    echo $i . ". " . $row['name'] . " (" . $row['email'] . ")<br>";
    $i++;
}
echo "<br><a href='index.html'>Back to Signup</a>";
?>
