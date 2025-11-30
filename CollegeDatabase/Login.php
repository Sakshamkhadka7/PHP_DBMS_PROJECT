<?php
session_start();

if (isset($_SESSION['logged_in'])) {
    header("Location: Welcome.php");
    exit();
}

if (isset($_POST['login'])) {
    $conn = mysqli_connect("localhost","root","","studentdbms");
    if (!$conn) { die("Connection failed: ".mysqli_connect_error()); }

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM studentbcsit WHERE Email='$email'";
    $result = mysqli_query($conn,$sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if ($password === $row['Password']) {
            $_SESSION['logged_in'] = true;
            header("Location: Welcome.php");
            exit();
        } else {
            echo "<script>alert('Incorrect Password');</script>";
        }
    } else {
        echo "<script>alert('Email not found');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>
<body>
<h2>Login</h2>
<form method="POST" action="">
<input type="email" name="email" placeholder="Email" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<input type="submit" name="login" value="Login">
</form>
<p>Don't have account? <a href="Register.php">Register here</a></p>
</body>
</html>
