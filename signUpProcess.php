<?php

require "connection.php";

$fname = $_POST["fname"];
$lname = $_POST["lname"];
$email = $_POST["email"];
$password = $_POST["password"];
$mobile = $_POST["mobile"];
$gender = $_POST["gender"];

if(empty($fname)){
    echo ("First name field should not be empty");
}else if(strlen($fname) > 50){
    echo ("First name must have less than 50 characters");
}else if(empty($lname)){
    echo ("Last name field should not be empty");
}else if(strlen($lname) > 50){
    echo ("Last name must have less than 50 characters");
}else if(empty($email)){
    echo ("Email address field should not be empty");
}else if(strlen($email) >= 100){
    echo ("Email address must have less than 100 characters");
}else if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    echo ("Invalid email address");
}else if(empty($password)){
    echo ("Password field should not be empty");
}else if(strlen($password) < 5 || strlen($password) > 20){
    echo ("Password must be between 5 - 20 characters");
}else if(empty($mobile)){
    echo ("Mobile field should not be empty");
}else if(strlen($mobile) != 10){
    echo ("Mobile must have 10 characters");
}else if(!preg_match("/07[0,1,2,4,5,6,7,8][0-9]/",$mobile)){
    echo ("Invalid mobile number");
}else{
    
$user_rs = Database::search("SELECT * FROM `user` WHERE `email`='".$email."' OR `mobile`='".$mobile."'");
$user_num = $user_rs->num_rows;

if($user_num > 0){
    echo ("Already have an account");
}else{
    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $date = $d->format("Y-m-d H:i:s");

    Database::iud("INSERT INTO `user`(`fname`,`lname`,`email`,`mobile`,`password`,`gender_id`,`joined_date`,`status`) VALUES 
    ('".$fname."','".$lname."','".$email."','".$mobile."','".$password."','".$gender."','".$date."','1')");

    echo ("success");

}

}

?>