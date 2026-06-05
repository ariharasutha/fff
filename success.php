<?php
session_start();

if(!isset($_SESSION['id']))
{
    header("Location: login.php");
    exit();
}

require_once "db/Database.php";

$db = new Database();

if(isset($_SESSION['cart']))
{
    $order_id = "ORD".time();

    foreach($_SESSION['cart'] as $item)
    {
        $product_name = $item['name'];
        $qty = $item['qty'];
        $price = $item['price'];
        $total = $qty * $price;

        $customer_name = $_SESSION['name'];
        $customer_email = $_SESSION['email'];

        $payment_method = "Online Payment";

        $db->conn->query("
            INSERT INTO orders
            (
                order_id,
                customer_name,
                customer_email,
                product_name,
                qty,
                price,
                total,
                payment_method
            )
            VALUES
            (
                '$order_id',
                '$customer_name',
                '$customer_email',
                '$product_name',
                '$qty',
                '$price',
                '$total',
                '$payment_method'
            )
        ");
    }

    unset($_SESSION['cart']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>
    <link rel="stylesheet" href="css/success.css">
</head>
<body>

<div class="success-box">
    <h1>✅ Order Placed Successfully</h1>
    <p>Thank you for your purchase.</p>
    <a href="welcome.php">Continue Shopping</a>
</div>

</body>
</html>