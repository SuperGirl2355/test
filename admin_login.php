<?php
session_start();

// If already logged in, redirect
if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header("Location: view_bookings.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password = $_POST['password'];

    if ($password === "KTT") {
        $_SESSION['admin'] = true;
        header("Location: view_bookings.php");
        exit;
    } else {
        $error = "Incorrect password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
</head>
<body>
    <h2>Admin Login</h2>
    <form method="POST">
        <label for="password">Enter Password:</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
    <p style="color:red;"><?php echo $error; ?></p>
</body>
</html>
