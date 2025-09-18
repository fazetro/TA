<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }

    // Save user to DB
    $sql = "INSERT INTO users (name, email) VALUES ('$name', '$email')";
    $conn->query($sql);

    // Send welcome email
    $subject = "Welcome to Task App";
    $message = "Hello $name,\n\nWelcome to our application!";
    $headers = "From: no-reply@taskapp.com";

    mail($email, $subject, $message, $headers);

    echo "Signup successful. Welcome email sent to $email.<br>";
    echo "<a href='users.php'>View Users</a>";
}
?>
