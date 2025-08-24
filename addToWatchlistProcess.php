<?php

session_start();
require "connection.php";

if (isset($_SESSION["u"])) {
    if (isset($_GET["id"])) {

        $email = $_SESSION["u"]["email"];
        $productId = $_GET["id"];

        Database::iud("INSERT INTO `watchlist` (`product_id`,`user_email`) VALUES ('" . $productId . "','" . $email . "')");

        echo ("success");

    } else {
        echo ("Something Went Wrong");
    }
} else {
    echo ("Please Sign In First");
}

?>
