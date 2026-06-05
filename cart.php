<?php
session_start();
if(!isset($_SESSION['id']))
{
    header("Location: login.php");
    exit();
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>
<link rel="stylesheet" href="css/cart.css">
<h2>Your Cart</h2>
<a href="welcome.php">⬅ Continue Shopping</a>

<table border="1" cellpadding="10">

<tr>
<th>Name</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>
<th>Action</th>
</tr>

<?php foreach($cart as $i => $item){
$subtotal = $item['price'] * $item['qty'];
$total += $subtotal;
?>

<tr>
<td><?php echo $item['name']; ?></td>
<td>₹<?php echo $item['price']; ?></td>

<td>
<form method="post" action="update.php">
<input type="hidden" name="index" value="<?php echo $i; ?>">
<input type="number" name="qty" value="<?php echo $item['qty']; ?>" min="1">
<button>Update</button>
</form>
</td>

<td>₹<?php echo $subtotal; ?></td>

<td>
<a href="remove.php?index=<?php echo $i; ?>">Remove</a>
</td>
</tr>

<?php } ?>

<tr>
<td colspan="3"><b>Total</b></td>
<td colspan="2"><b>₹<?php echo $total; ?></b></td>
</tr>

</table>

<br>

<a href="checkout.php" class="checkout">Checkout</a>