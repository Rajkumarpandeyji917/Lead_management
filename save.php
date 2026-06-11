<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "formdb";

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];

// Insert query
$sql = "INSERT INTO users (fullname, email, phone)
VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $fullname, $email, $phone);

if ($stmt->execute()) {
    header("Location: index.php?message=Data inserted successfully!");
   
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();

?>
