<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "projects";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $stmt = $conn->prepare("SELECT * FROM logdb WHERE name = ? AND id = ?");
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        echo "Login successful!".$result->fetch_assoc()['name'];
        
    } else {
        echo "Invalid username or password.";
    }
    $stmt->close();
}
$conn->close();
?>