<?php

session_start();
require "connection.php";

if (isset($_SESSION["p"])) {

    $productId = $_SESSION["p"]["id"];

    $title = $_POST["title"];
    $deliveryFee = $_POST["deliveryFee"];
    $qty = $_POST["qty"];
    $description = $_POST["description"];

    Database::iud("UPDATE `product` SET `title`='" . $title . "',`delivery_fee`='" . $deliveryFee . "',`qty`='" . $qty . "',
    `description`='" . $description . "' WHERE `id`='" . $productId . "'");

    echo ("Product updated successfully");

    $length = sizeof($_FILES);
    $allowed_img_extentions = array("image/jpg", "image/jpeg", "image/png", "image/svg+xml");

    if ($length <= 3 && $length > 0) {

        for ($x = 0; $x < $length; $x++) {
            if (isset($_FILES["image" . $x])) {

                $img_file = $_FILES["image" . $x];
                $file_type = $img_file["type"];

                if (in_array($file_type, $allowed_img_extentions)) {

                    $new_img_extentions;

                    if ($file_type == "image/jpg") {
                        $new_img_extentions = ".jpg";
                    }else if ($file_type == "image/jpeg") {
                        $new_img_extentions = ".jpeg";
                    }else if ($file_type == "image/png") {
                        $new_img_extentions = ".png";
                    }else if ($file_type == "image/svg+xml") {
                        $new_img_extentions = ".svg";
                    }

                    $file_name = "resources/mobile_images/".$title."_".$x."_".uniqid().$new_img_extentions;
                    move_uploaded_file($img_file["tmp_name"],$file_name);

                    Database::iud("UPDATE `images` SET `path`='".$file_name."' WHERE `product_id`='".$productId."'");

                    echo ("Image updated successfully");

                } else {
                    echo ("Invalid Image type");
                }
            }
        }

    } else {
        echo ("Invalid Image Count!");
    }

}else {
    header("Location:myProduct.php");
}
