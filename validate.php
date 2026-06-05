<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "model/User.php";

$user = new User();

$result = $user->register(
    $_POST['name'],
    $_POST['age'],
    $_POST['mobileno'],
    $_POST['email'],
    $_POST['password']
);

echo $result;
?>