<?php
session_start();


if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}


$username = isset($_SESSION['user']) ? $_SESSION['user'] : "Guest";


$role = (isset($_SESSION['role']) && $_SESSION['role'] == "admin") ? "Admin" : "Encoder";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Dashboard</h2>

<nav>
    <a href="#">Dashboard</a> |
    <a href="#">Categories</a> |
    <a href="#">Products</a>
</nav>

<hr>

<?php

echo "<h3>Welcome, " . htmlspecialchars($username) . " ($role) | <a href='logout.php'>Logout</a></h3>";
?>

</body>
</html>