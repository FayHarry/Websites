<?php
include 'config/db.php';

$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order <?php echo $product['name']; ?> | Fhary's ChickenInn</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff3e6; /* Light chicken-themed background */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .order-container {
            background-color: #ffe6cc; /* Card background */
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.2);
            width: 350px;
            text-align: center;
        }

        h2 {
            color: #d35400;
            margin-bottom: 20px;
        }

        label {
            display: block;
            text-align: left;
            margin-top: 10px;
            color: #333;
            font-weight: bold;
        }

        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        button {
            background-color: orange;
            color: white;
            border: none;
            padding: 10px 20px;
            margin-top: 15px;
            cursor: pointer;
            border-radius: 8px;
            font-size: 16px;
        }

        button:hover {
            background-color: #e67e22;
        }

        a.back {
            display: block;
            margin-top: 15px;
            color: red;
            text-decoration: none;
        }

        a.back:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="order-container">
    <h2>Order <?php echo $product['name']; ?></h2>

    <form action="backend/save_order.php" method="POST">
        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
        <input type="hidden" name="price" value="<?php echo $product['price']; ?>">

        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" id="quantity" required>

        <label for="phone">Phone (2547XXXXXXXX):</label>
        <input type="text" name="phone" id="phone" required>

        <button type="submit">Pay with M-Pesa</button>
    </form>

    <a href="menu.php" class="back">Back to Menu</a>
    <a href="profile.php" class="back-home">My Profile</a>
</div>

</body>
</html>