<?php
session_start();

if (!isset($_SESSION['user_email'])) {
    echo "Access denied. Please login.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['user_name']; ?> 🎉</h2>

    <p>Login successful. This is your dashboard.</p>

    <a href="login.html">Logout</a>
</body>
</html>