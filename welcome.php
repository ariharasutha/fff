<?php
session_start();

if(!isset($_SESSION['name'])){
    header("Location:login.php");
    exit();
}

$products = [
    ["id"=>1,"name"=>"Laptop","price"=>50000,'image'=>'image/download.jpeg'],
    ["id"=>2,"name"=>"Mobile","price"=>20000,'image'=>'image/download (1).jpeg'],
    ["id"=>3,"name"=>"Headphones","price"=>3000,'image'=>'image/smartphone.jpeg']
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Welcome</title>
<link rel="stylesheet" href="css/welcome.css">

<style>
.product{
    border:1px solid #ccc;
    padding:15px;
    margin:10px;
    width:220px;
    display:inline-block;
    text-align:center;
}
</style>
</head>

<body>
<div class="container">
<div class="top-menu">
    <a href="logout.php">Logout</a>
    <a href="cart.php">🛒 Cart</a>
    <a href="login.php" >login</a>
</div>

<?php if($_SESSION['role']=="admin"){ ?>

<h2>Admin Dashboard</h2>
<a href="view.php">Manage Users</a>

<?php } else { ?>

    <h1>Welcome <?php echo $_SESSION['name']; ?></h1>

<h2>Products</h2>

<?php foreach($products as $p){ ?>

<div class="product">

<img src="<?php echo $p['image']; ?>" width="180">

<h3><?php echo $p['name']; ?></h3>
<p>₹<?php echo $p['price']; ?></p>

<!-- ADD TO CART -->
<form action="add_to_cart.php" method="post">
<input type="hidden" name="id" value="<?php echo $p['id']; ?>">
<input type="hidden" name="name" value="<?php echo $p['name']; ?>">
<input type="hidden" name="price" value="<?php echo $p['price']; ?>">
<button type="submit">Add To Cart</button>
</form>

<br>

<!-- BUY NOW -->
<form action="buy_now.php" method="post">
<input type="hidden" name="id" value="<?php echo $p['id']; ?>">
<input type="hidden" name="name" value="<?php echo $p['name']; ?>">
<input type="hidden" name="price" value="<?php echo $p['price']; ?>">
<button type="submit">Buy Now</button>
</form>

</div>

<?php } ?>

<br><br>

<?php } ?>

<br><br>
</div>

</body>
</html>