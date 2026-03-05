<?php
session_start();
include 'config/db.php';

$message = '';

if(isset($_POST['register'])){
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email exists
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($check->num_rows > 0){
        $message = "Email already registered!";
    } else {
        $conn->query("INSERT INTO users (fullname, email, phone, password)
                     VALUES ('$fullname', '$email', '$phone', '$password')");
        $message = "Registration successful! <a href='login.php'>Login here</a>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Fhary's ChickenInn</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h2>Register Account</h2>

<form method="POST">
    Full Name:<br>
    <input type="text" name="fullname" required><br><br>
    Email:<br>
    <input type="email" name="email" required><br><br>
    Phone:<br>
    <input type="text" name="phone" required><br><br>
    Password:<br>
    <input type="password" name="password" required><br><br>
    <button type="submit" name="register">Register</button>
</form>

<p style="color:red;"><?php echo $message; ?></p>

<a href="login.php">Already have an account? Login</a>
</body>
</html>