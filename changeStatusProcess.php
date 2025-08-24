<?php

require "connection.php";

$productId = $_GET["productId"];

$product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $productId . "'");
$product_num = $product_rs->num_rows;

if ($product_num == 1) {

    $product_data = $product_rs->fetch_assoc();
    $statusId = $product_data["status_id"];

    if ($statusId == 1) {

        Database::iud("UPDATE `product` SET `status_id`='2' WHERE `id`='" . $productId . "'");
        echo ("deactivated");

    } else if ($statusId == 2) {

        Database::iud("UPDATE `product` SET `status_id`='1' WHERE `id`='" . $productId . "'");
        echo ("activated");

    }

} else {
    echo ("Something went wrong.");
}
