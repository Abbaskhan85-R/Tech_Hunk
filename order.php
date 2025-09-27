<?php
include './config.php';

$email      = $_POST['email'];
$firstname  = $_POST['firstname'];
$lastname   = $_POST['lastname'];
$address    = $_POST['address'];
$city       = $_POST['city'];
$postal     = $_POST['postal'];
$phone      = $_POST['phone'];
$free       = $_POST['free'];
$cash       = $_POST['cash'];
$saveinfo   = isset($_POST['saveinfo']) ? 1 : 0;

$newfname       = $_POST['newfname'];
$newlname       = $_POST['newlname'];
$newaddress     = $_POST['newaddress'];
$newcity        = $_POST['newcity'];
$newpostalcode  = $_POST['newpostalcode'];
$newphone       = $_POST['newphone'];
$newinfo        = isset($_POST['newinfo']) ? 1 : 0;
$product_info   =  urldecode($_POST['product_info']);
$product_info   =  json_decode($product_info);
$product_info   =  json_encode($product_info);



$encodeUser = json_encode([
    'email'         => $email,
    'firstname'     => $firstname,
    'lastname'      => $lastname,
    'address'       => $address,
    'city'          => $city,
    'postal'        => $postal,
    'phone'         => $phone,
    'free'          => $free,
    'cash'          => $cash,
    'saveinfo'      => $saveinfo,
    'newfname'      => $newfname,
    'newlname'      => $newlname,
    'newaddress'    => $newaddress,
    'newcity'       => $newcity,
    'newpostalcode' => $newpostalcode,
    'newphone'      => $newphone,
    'newinfo'       => $newinfo
]);

$insert = "INSERT INTO orders (product_info,user_info) VALUE ('$product_info' , '$encodeUser')";

mysqli_query($connection,$insert);
?>
