<?php
session_start();

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

$id = $_POST['id'];

$found = false;

foreach($_SESSION['cart'] as &$item){
    if($item['id'] == $id){
        $item['qty'] += 1;
        $found = true;
        break;
    }
}

if(!$found){
    $_SESSION['cart'][] = [
        'id'=>$_POST['id'],
        'name'=>$_POST['name'],
        'price'=>$_POST['price'],
        'qty'=>1
    ];
}

header("Location: cart.php");
exit;
?>