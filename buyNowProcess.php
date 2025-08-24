<?php

session_start();

require "connection.php";

if (isset($_SESSION["u"])) {

    $product_id = $_GET["id"];
    $qty = $_GET["qty"];
    $email = $_SESSION["u"]["email"];

    $array;

    $id = uniqid();

    $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $product_id . "'");
    $product_data = $product_rs->fetch_assoc();

    $address_rs = Database::search("SELECT * FROM `user_has_address` WHERE `user_email`='" . $email . "'");
    $address_num = $address_rs->num_rows;

    if ($address_num == 1) {

        $address_data = $address_rs->fetch_assoc();
        $city_id = $address_data["city_id"];

        $address = $address_data["line1"] . " " . $address_data["line2"];

        $city_rs = Database::search("SELECT * FROM `city` WHERE `id`='" . $city_id . "'");
        $city_data = $city_rs->fetch_assoc();

        $city = $city_data["city"];

        $title = $product_data["title"];

        $delivery_fee = $product_data["delivery_fee"];

        $total = ((int)$product_data["price"] * (int)$qty) + (int)$delivery_fee;

        $fname = $_SESSION["u"]["fname"];
        $lname = $_SESSION["u"]["lname"];
        $mobile = $_SESSION["u"]["mobile"];

        $merchant_id="1221854";  
        $merchant_secret= "MTI3NTkzNDk1NTE3MjAxMDMxNzUyNDYyNzI0NDAzMzQwMzg4NTQyNw==";  
        $currency = "LKR";

        $hash = strtoupper(
            md5( 
                $merchant_id .  
                $id . 
                number_format($total, 2, '.', '') .  
                $currency .
                strtoupper(md5($merchant_secret)) 
            ) 
        );

        
        $array["id"] = $id;
        $array["title"] = $title;
        $array["total"] = $total;
        $array["qty"] = $qty;
        $array["fname"] = $fname;
        $array["lname"] = $lname;
        $array["email"] = $email;
        $array["mobile"] = $mobile;
        $array["address"] = $address;
        $array["city"] = $city;
        $array["hash"] = $hash;

        echo json_encode($array);

    } else {
        // header("Location:myProfile.php");
        echo ("2");
    }

} else {
    // header("Location:signIn.php");
    echo ("1");
}

?>