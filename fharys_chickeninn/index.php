<?php
session_start();

// Redirect to login page if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fhary's ChickenInn</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #fff8f0;
        }

        h1 {
            margin-top: 20px;
            color: #d35400;
        }

        h2 {
            color: #555;
        }

        p {
            font-size: 18px;
            color: #555;
        }

        .home-image {
            width: 80%;
            max-width: 700px;
            border-radius: 15px;
            margin-top: 20px;
        }

        button {
            background-color: orange;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 8px;
            margin-top: 15px;
        }

        button:hover {
            background-color: #e67e22;
        }

        a.logout {
            display: inline-block;
            margin-top: 10px;
            color: red;
            text-decoration: none;
            font-weight: bold;
        }

        a.logout:hover {
            text-decoration: underline;
        }

        footer {
            margin-top: 40px;
            padding: 15px;
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h1>Welcome to Fhary's ChickenInn 🍗</h1>

<!-- Welcome message for logged-in user -->
<h2>Hello, <?php echo $_SESSION['user_name']; ?>!</h2>
<a href="logout.php" class="logout">Logout</a>

<p>Delicious, Fresh & Affordable Chicken</p>

<!-- Restaurant Image -->
<img src="images/restaurant.png" alt="Fhary's ChickenInn Restaurant" class="home-image" 
     onerror="this.src='images/placeholder.png';">

<br><br>

<a href="menu.php">
    <button>View Our Menu</button>
</a>

<footer>
    <p>© 2026 Fhary's ChickenInn</p>
</footer>

</body>
</html>