<?php

session_start();
require "connection.php";

$email = $_SESSION["a"]["email"];

$brand = $_POST["brand"];
$model = $_POST["model"];
$title = $_POST["title"];
$colour = $_POST["colour"];
$condition = $_POST["condition"];
$price = $_POST["price"];
$deliveryFee = $_POST["deliveryFee"];
$qty = $_POST["qty"];
$description = $_POST["description"];

if ($brand == 0) {
    echo ("Please select a Brand");
} else if ($model == 0) {
    echo ("Please select a Model");
} else if (empty($title)) {
    echo ("Please Enter a Title");
} else if (strlen($title <= 100)) {
    echo ("Title must be lower than 100 characters");
} else if ($colour == 0) {
    echo ("Please select a colour");
} else if (empty($price)) {
    echo ("Please Enter the Price.");
} else if (!is_numeric($price)) {
    echo ("Invalid input for Price");
} else if (empty($deliveryFee)) {
    echo ("Please Enter the delivery fee.");
} else if (!is_numeric($deliveryFee)) {
    echo ("Invalid input for delivery fee");
} else if (empty($qty)) {
    echo ("Please Enter the Quantity.");
} else if ($qty == "0" | $qty == "e" | $qty < 0) {
    echo ("Invalid input for Quantity");
} else if (empty($description)) {
    echo ("Please Enter a Description.");
} else {

    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $date = $d->format("Y-m-d H:i:s");

    $status = 1;

    Database::iud("INSERT INTO `product`
    (`title`,`price`,`qty`,`description`,`datetime_added`,`delivery_fee`,`brand_id`,`model_id`,`condition_id`,`status_id`,`colour_id`,`user_email`)
    VALUES('" . $title . "','" . $price . "','" . $qty . "','" . $description . "','" . $date . "','" . $deliveryFee . "','" . $brand . "','" . $model . "','" . $condition . "','" . $status . "','" . $colour . "','" . $email . "')");

    echo ("Product added successfully");

    $product_id = Database::$connection->insert_id;

    $length = sizeof($_FILES);

    if ($length > 0) {

        $allowed_img_extentions = array("image/jpg", "image/jpeg", "image/png", "image/svg+xml");

        for ($x = 0; $x < $length; $x++) {
            if (isset($_FILES["image" . $x])) {

                $img_file = $_FILES["image" . $x];
                $file_extention = $img_file["type"];

                if (in_array($file_extention, $allowed_img_extentions)) {

                    $new_img_extention;

                    if ($file_extention == "image/jpg") {
                        $new_img_extention = ".jpg";
                    } else if ($file_extention == "image/jpeg") {
                        $new_img_extention = ".jpeg";
                    } else if ($file_extention == "image/png") {
                        $new_img_extention = ".png";
                    } else if ($file_extention == "image/svg+xml") {
                        $new_img_extention = ".svg";
                    }

                    $file_name = "resources/mobile_images/" . $title . "_" . $x . "_" . uniqid() . $new_img_extention;
                    move_uploaded_file($img_file["tmp_name"], $file_name);

                    Database::iud("INSERT INTO `images`(`path`,`product_id`) VALUES ('" . $file_name . "','" . $product_id . "')");
                } else {
                    echo ("Invalid Image type");
                }
            }
        }

        echo ("Product image added successfully");
    } else {
        echo ("Invalid image count");
    }
}
