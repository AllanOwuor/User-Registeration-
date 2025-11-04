<?php
  include '...\user_records.php';
// Database connection configuration
$servername = "localhost";  // Change if needed
$username = "root";         // Change to your MySQL username
$password = "";             // Change to your MySQL password
$dbname = "portfolio_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to sanitize input data
function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = sanitize_input($_POST['firstName']);
    $lastname = sanitize_input($_POST['lastName']);
    $age = (int)$_POST['age'];
    $gender = sanitize_input($_POST['gender']);

    // Prepare and bind to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, age, gender) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $firstname, $lastname, $age, $gender);

    if ($stmt->execute()) {
        echo "User registered successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}


$conn->close();
?>

