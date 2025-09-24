<?php
include './config.php';

$name = mysqli_real_escape_string($connection, $_POST['name']);
$color = mysqli_real_escape_string($connection, $_POST['color']);
$desc = mysqli_real_escape_string($connection, $_POST['description']);
$price = $_POST['price'];
$discount = $_POST['discount'];

$imageName = $_FILES['image']['name'];
$tmpName = $_FILES['image']['tmp_name'];

move_uploaded_file($tmpName, './product_images/' . $imageName);

$insert = "INSERT INTO product (name, color, price, discount_price, discriptiion, image) 
           VALUES ('$name', '$color', $price, $discount, '$desc', '$imageName')";

mysqli_query($connection, $insert);

header("Location: add-product.php");
exit;
?>
