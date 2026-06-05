<?php
session_start();

$_SESSION['cart'][$_POST['index']]['qty'] = $_POST['qty'];

header("Location: cart.php");
exit;
?>