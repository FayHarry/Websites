<?php
include 'config/db.php';
$result = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fhary's ChickenInn Menu 🍗</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff3e6; /* Soft chicken-themed background */
            text-align: center;
            margin: 0;
            padding: 0;
        }

        h1 {
            margin-top: 20px;
            color: #d35400;
        }

        .back-home {
            display: inline-block;
            margin: 15px;
            padding: 10px 20px;
            background-color: orange;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .back-home:hover {
            background-color: #e67e22;
        }

        .menu-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin: 20px;
        }

        .menu-item {
            background-color: #ffe6cc; /* Card background */
            border-radius: 15px;
            margin: 15px;
            padding: 15px;
            width: 220px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }

        .menu-item img {
            width: 100%;
            border-radius: 10px;
        }

        .menu-item h3 {
            color: #d35400;
            margin: 10px 0 5px 0;
        }

        .menu-item p {
            font-size: 16px;
            color: #333;
        }

        .menu-item a {
            display: inline-block;
            margin-top: 10px;
            background-color: orange;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 8px;
        }

        .menu-item a:hover {
            background-color: #e67e22;
        }
    </style>
</head>
<body>

<h1>Fhary's ChickenInn Menu 🍗</h1>

<!-- Back to Home button -->
<a href="index.php" class="back-home">Back to Home</a>

<div class="menu-container">
<?php while($row = $result->fetch_assoc()) { ?>
    <div class="menu-item">
        <h3><?php echo $row['name']; ?></h3>
        <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" onerror="this.src='images/placeholder.png';">
        <p>Price: Ksh <?php echo $row['price']; ?></p>
        <a href="order.php?id=<?php echo $row['id']; ?>">Order Now</a>
    </div>
<?php } ?>
</div>

</body>
</html>