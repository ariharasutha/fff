<?php
session_start();

require_once "db/Database.php";

$db = new Database();

$id = $_SESSION['id'];

$check = $db->conn->query(
    "SELECT * FROM user WHERE id='$id'"
);

if($check->num_rows == 0)
{
    die("User not found");
}

$user = $check->fetch_assoc();

$_SESSION['payment'] = $_POST['payment'];
$_SESSION['total'] = $_POST['total'];

$_SESSION['order_id'] = "ORD".rand(10000,99999);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment Processing</title>
    <link rel="stylesheet" href="css/payment.css">
</head>
<body>

<div class="payment-box">
    <h2>Processing Payment...</h2>

    <p>
        <strong>Order ID:</strong>
        <?php echo $_SESSION['order_id']; ?>
    </p>
    <p><strong>Payment Method:</strong> <?php echo $_SESSION['payment']; ?></p>

<p><strong>Total Amount:</strong> ₹<?php echo $_SESSION['total']; ?></p>





    <a href="success.php">Confirm Payment</a>
</div>

</body>
</html>