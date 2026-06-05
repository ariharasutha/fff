<?php
session_start();
if(!isset($_SESSION['id']))
{
    header("Location: login.php");
    exit();
}

$total = 0;

// cart
if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $item){
        $total += $item['price'] * $item['qty'];
    }
}

// buynow
elseif(isset($_SESSION['buynow'])){
    $total = $_SESSION['buynow']['price'];
}
else{
    die("Cart empty");
}
?>

<h2>Checkout</h2>

<p>Total: ₹<?php echo $total; ?></p>
<link rel="stylesheet" href="css/checkout.css">

<form action="payment.php" method="post">

<p name="address">PAYMENT METHOD</p>
<br><br>

<label><input type="radio" name="payment" value="GPay" required> GPay</label>
<label><input type="radio" name="payment" value="PhonePe"> PhonePe</label>
<label><input type="radio" name="payment" value="COD"> COD</label>

<input type="hidden" name="total" value="<?php echo $total; ?>">

<br><br>

<button>Pay Now</button>

</form>