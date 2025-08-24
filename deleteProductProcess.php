<?php

session_start();

require "connection.php";

$email = $_SESSION["a"]["email"];
$pid = $_GET["id"];

Database::iud("DELETE FROM `images` WHERE `product_id`='".$pid."'");

Database::iud("DELETE FROM `product` WHERE `id`='".$pid."' AND `user_email`='".$email."'");

echo ("success");

?>