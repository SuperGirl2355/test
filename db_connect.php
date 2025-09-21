<?php
$servername = "localhost";
$username = "root";
$password = ""; // root password, usually empty
$dbname = "test"; // must match the database you created
$port = 3307;     // your MySQL port

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected successfully!";
}
?>
