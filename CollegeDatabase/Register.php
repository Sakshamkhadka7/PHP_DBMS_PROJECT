<?php
session_start();

if (isset($_SESSION['logged_in'])) {
    header("Location: Welcome.php");
    exit();
}

if (isset($_POST['submit'])) {
    $conn = mysqli_connect("localhost","root","","studentdbms");
    if (!$conn) { die("Connection failed: ".mysqli_connect_error()); }

    $name     = $_POST['first'];
    $lastname = $_POST['last'];
    $address  = $_POST['address'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirmPassword'];
    $number   = $_POST['number'];

    if ($password !== $confirm) {
        echo "<script>alert('Passwords do not match');</script>";
    } else {
        $sql = "INSERT INTO studentbcsit(`Name`,`LastName`,`Address`,`Email`,`Password`,`ConfirmPassword`,`Number`) 
                VALUES ('$name','$lastname','$address','$email','$password','$confirm','$number')";
        if (mysqli_query($conn,$sql)) {
            $_SESSION['Registered'] = true;
            header("Location: Login.php");
            exit();
        } else {
            echo "Error: ".mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
</head>
<body>
<h2>Register</h2>
<form method="POST" action="">
<input type="text" name="first" placeholder="First Name" required><br>
<input type="text" name="last" placeholder="Last Name" required><br>
<input type="text" name="address" placeholder="Address" required><br>
<input type="email" name="email" placeholder="Email" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<input type="password" name="confirmPassword" placeholder="Confirm Password" required><br>
<input type="number" name="number" placeholder="Phone Number" required><br>
<input type="submit" name="submit" value="Register">
</form>
<p>Already registered? <a href="Login.php">Login here</a></p>
</body>
</html>
