<?php

require "connection.php";

if (isset($_GET["id"])) {

    $watchlistId = $_GET["id"];

    $watchlist_rs = Database::search("SELECT * FROM `watchlist` WHERE `id`='" . $watchlistId . "'");
    $watchlist_num = $watchlist_rs->num_rows;
    $watchlist_data = $watchlist_rs->fetch_assoc();

    Database::iud("INSERT INTO `recent` (`product_id`,`user_email`) VALUES ('" . $watchlist_data["product_id"] . "','" . $watchlist_data["user_email"] . "')");

    Database::iud("DELETE FROM `watchlist` WHERE `id`='" . $watchlistId . "'");

    echo ("success");
    
} else {
    echo ("Something Went Wrong");
}

?>
