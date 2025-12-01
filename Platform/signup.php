<?php
// Database credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cpc_library";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$student_id = $_POST['student_id'];
$year_section = $_POST['year_section'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// Validate passwords match
if ($password !== $confirm_password) {
    die("Passwords do not match. Please go back and try again.");
}

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Prepare SQL to insert data
$stmt = $conn->prepare("INSERT INTO students (first_name, last_name, student_id, year_section, email, password) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $first_name, $last_name, $student_id, $year_section, $email, $hashed_password);

// Execute and check
if ($stmt->execute()) {
    echo "Account created successfully! <a href='index.html'>Go to login</a>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
