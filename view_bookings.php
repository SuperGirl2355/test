<?php

session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: admin_login.php");
    exit;
}

include 'db_connect.php';

$result = $conn->query("SELECT * FROM bookings ORDER BY created_at DESC");

echo "<h2>All Bookings</h2>";
echo "<table border='1' cellpadding='8'>";
echo "<tr><th>Package</th><th>Name</th><th>Email</th><th>Phone</th><th>Check In</th><th>Check Out</th><th>Hotel</th><th>Requirements</th><th>Created At</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['package']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['phone']}</td>
            <td>{$row['checkIn']}</td>
            <td>{$row['checkOut']}</td>
            <td>{$row['hotel']}</td>
            <td>{$row['requirements']}</td>
            <td>{$row['created_at']}</td>
          </tr>";
}
echo "</table>";

$conn->close();
?>
