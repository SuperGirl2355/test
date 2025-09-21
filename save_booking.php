<?php
// Include database connection
include('db_connect.php');

// Get form data
$package = $_POST['package'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$checkIn = $_POST['checkIn'];
$checkOut = $_POST['checkOut'];
$hotel = $_POST['hotel'];
$requirements = $_POST['requirements'];

// Insert into bookings table
$stmt = $conn->prepare("INSERT INTO bookings (package, name, email, phone, checkIn, checkOut, hotel, requirements) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssss", $package, $name, $email, $phone, $checkIn, $checkOut, $hotel, $requirements);

if ($stmt->execute()) {
    echo "Booking saved successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
