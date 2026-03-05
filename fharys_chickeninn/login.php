<?php
session_start();
include 'config/db.php';

$message = '';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($result->num_rows == 1){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];
            header("Location: index.php");
            exit();
        } else {
            $message = "Incorrect password!";
        }
    } else {
        $message = "Email not registered!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Fhary's ChickenInn</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<h2>Login</h2>

<form method="POST">
    Email:<br>
    <input type="email" name="email" required><br><br>
    Password:<br>
    <input type="password" name="password" required><br><br>
    <button type="submit" name="login">Login</button>
</form>

<p style="color:red;"><?php echo $message; ?></p>

<a href="register.php">Don't have an account? Register here</a>
</body>
</html>