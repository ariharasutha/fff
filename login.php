<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "model/User.php";

$error = "";

if(isset($_POST['login']))
{
    $user = new User();

   $loggedInUser = $user->login(
    $_POST['email'],
    $_POST['password']
);

if($loggedInUser)
{
    $_SESSION['id'] = $loggedInUser['id'];
    $_SESSION['name'] = $loggedInUser['name'];
    $_SESSION['email'] = $loggedInUser['email'];
    $_SESSION['role'] = $loggedInUser['role'];

        header("Location:welcome.php");
        exit();
    }
    else
    {
        $error = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/login.css">
</head>

<body>

<div class="login-container">

    <div class="left">
        <h1>Get Started</h1>

        <p>Don't have an account yet? Register.</p>

        <a href="index.php" class="btn">
            Register
        </a>
    </div>

    <div class="right">

        <form method="POST">

            <h2>Login</h2>

            <input
                type="email"
                name="email"
                placeholder="Email"
                autocomplete="off"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Password"
                required
            >

            <button
                type="submit"
                name="login">
                Login
            </button>

            <p class="error">
                <?php echo $error; ?>
            </p>

            <a href="index.php" class="register-link">
                New User ? Register
            </a>

        </form>

    </div>

</div>

</body>
</html>