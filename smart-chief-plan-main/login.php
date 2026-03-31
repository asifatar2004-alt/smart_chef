<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "smartchef");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$email = $_POST['email'];
$password = $_POST['password'];

// Check user
$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "Login Successful!";
    // redirect to dashboard
    header("Location: chef.html");
} else {
    echo "Invalid Email or Password!";
}

$conn->close();
?>