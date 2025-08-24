<?php

session_start();
require "connection.php";

if(isset($_SESSION["u"])){

    $orderId = $_POST["orderId"];
    $id = $_POST["id"];
    $email = $_POST["email"];
    $total = $_POST["total"];
    $qty = $_POST["qty"];

    $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='".$id."'");
    $product_data = $product_rs->fetch_assoc();

    $current_qty = $product_data["qty"];
    $new_qty = $current_qty - $qty;

    Database::iud("UPDATE `product` SET `qty`='".$new_qty."' WHERE `id`='".$id."'");

    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $date = $d->format("Y-m-d H:i:s");
    
    Database::iud("INSERT INTO `invoice`(`order_id`,`date`,`total`,`qty`,`status`,`product_id`,`user_email`) 
    VALUES ('".$orderId."','".$date."','".$total."','".$qty."','0','".$id."','".$email."')");

    echo ("success");
    
}
