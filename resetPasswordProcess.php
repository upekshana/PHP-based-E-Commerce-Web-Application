<?php

session_start();
require "connection.php";

$email = $_POST["email"];
$newPassword = $_POST["newPassword"];
$confirmPassword = $_POST["confirmPassword"];
$verificationCode = $_POST["verificationCode"];

if (empty($email)) {
    echo ("Please enter your email address");
} else if (empty($newPassword)) {
    echo ("Please enter a new password");
} else if (strlen($newPassword) < 5 || strlen($newPassword) > 20) {
    echo ("Password must be between 5-20 characters");
} else if (empty($confirmPassword)) {
    echo ("Please confirm your new password");
} else if ($newPassword != $confirmPassword) {
    echo ("Password dose not matched");
} else if (empty($verificationCode)) {
    echo ("Please enter your verification code");
} else {

    $user_rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "' AND `verification_code`='" . $verificationCode . "'");
    $user_num = $user_rs->num_rows;

    if ($user_num == 1) {

        Database::iud("UPDATE `user` SET `password`='" . $newPassword . "' WHERE `email`='" . $email . "'");
        echo ("success");
    } else {
        echo ("Invalid email or verification code");
    }
}
?>