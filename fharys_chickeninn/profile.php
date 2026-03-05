<?php
session_start();
include 'config/db.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Get user info
$user_id = $_SESSION['user_id'];
$user_query = $conn->query("SELECT * FROM users WHERE id=$user_id");
$user = $user_query->fetch_assoc();

// Get past orders
$orders_query = $conn->query("SELECT * FROM orders WHERE user_id=$user_id ORDER BY order_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $user['name']; ?> | Fhary's ChickenInn Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff3e6;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        h1 {
            color: #d35400;
            margin-top: 20px;
        }

        .profile-container {
            background-color: #ffe6cc;
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }

        h2 {
            color: #d35400;
            margin-bottom: 10px;
        }

        p {
            font-size: 16px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
        }

        th {
            background-color: #d35400;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        a.back-home {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background-color: orange;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        a.back-home:hover {
            background-color: #e67e22;
        }
    </style>
</head>
<body>

<h1>Welcome, <?php echo $user['name']; ?>!</h1>

<div class="profile-container">
    <h2>Your Details</h2>
    <p><strong>Name:</strong> <?php echo $user['name']; ?></p>
    <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
    <p><strong>Phone:</strong> <?php echo $user['phone']; ?></p>

    <h2>Past Orders</h2>
    <?php if($orders_query->num_rows > 0): ?>
        <table>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Amount (Ksh)</th>
                <th>Date</th>
                <th>Payment Status</th>
            </tr>
            <?php while($order = $orders_query->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $order['product_name']; ?></td>
                    <td><?php echo $order['quantity']; ?></td>
                    <td><?php echo $order['amount']; ?></td>
                    <td><?php echo date("d M Y H:i", strtotime($order['order_date'])); ?></td>
                    <td><?php echo $order['payment_status']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>You have no past orders.</p>
    <?php endif; ?>

    <a href="index.php" class="back-home">Back to Home</a>
</div>

</body>
</html>