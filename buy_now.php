<?php
session_start();

$_SESSION['buynow'] = [
    'id'=>$_POST['id'],
    'name'=>$_POST['name'],
    'price'=>$_POST['price'],
    'qty'=>1
];

header("Location: checkout.php");
exit;
?>