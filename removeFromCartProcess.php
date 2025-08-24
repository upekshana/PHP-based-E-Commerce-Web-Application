<?php

require "connection.php";

if(isset($_GET["id"])){

    $cartId = $_GET["id"];

    $cart_rs = Database::search("SELECT * FROM `cart` WHERE `id`='".$cartId."'");
    $cart_data = $cart_rs->fetch_assoc();

    $email = $cart_data["user_email"];
    $product_id = $cart_data["product_id"];

    Database::iud("INSERT INTO `recent`(`product_id`,`user_email`) VALUES ('".$product_id."','".$email."');");
    Database::iud("DELETE FROM `cart` WHERE `id`='".$cartId."'");

    echo ("success");

}else{
    echo ("Something went wrong");
}

?>