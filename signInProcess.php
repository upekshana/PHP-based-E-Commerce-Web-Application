<?php

session_start();
require "connection.php";

$email = $_POST["email"];
$password = $_POST["password"];
$rememberMe = $_POST["rememberMe"];

if(empty($email)){
    echo ("Email address field should not be empty");
}else if(strlen($email) > 100){
    echo ("Email address must be less than 100 characters");
}else if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    echo ("Invalid email address");
}else if(empty($password)){
    echo ("Password field should not be empty");
}else if(strlen($password) < 5 || strlen($password) > 20){
    echo ("Password must be between 5-20 characters");
}else{
    
    $user_rs = Database::search("SELECT * FROM `user` WHERE `email`='".$email."' AND `password`='".$password."'");
    $user_num = $user_rs->num_rows;
    
    if ($user_num == 1){
        echo ("success");

        $user_data = $user_rs->fetch_assoc();
        $_SESSION["u"] = $user_data;

        if ($rememberMe == "true"){
            setcookie("email",$email,time()+(60*60*24*365));
            setcookie("password",$password,time()+(60*60*24*365));
        }else{
            setcookie("email","",-1);
            setcookie("password","",-1);
        }
        
    }else{
        echo ("Invalid email address or password");
    }
}

?>