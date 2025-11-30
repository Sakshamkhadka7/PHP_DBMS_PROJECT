<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: Login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Welcome</title>
</head>
<body>
<h1>Welcome! You are logged in.</h1>
<a href="Logout.php">Logout</a>
</body>
</html>
