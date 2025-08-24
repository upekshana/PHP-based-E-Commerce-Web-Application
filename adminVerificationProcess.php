<?php

require "connection.php";

require "SMTP.php";
require "PHPMailer.php";
require "Exception.php";

use PHPMailer\PHPMailer\PHPMailer;

if(isset($_POST["email"])){

    $email = $_POST["email"];

    $admin_rs = Database::search("SELECT * FROM `admin` WHERE `email`='".$email."'");
    $admin_num = $admin_rs->num_rows;

    if($admin_num > 0){

        $verificationCode = uniqid();

        Database::iud("UPDATE `admin` SET `verification_code`='".$verificationCode."' WHERE `email`='".$email."'");

        $mail = new PHPMailer;
            $mail->IsSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'upekshana2000@gmail.com';
            $mail->Password = 'nxzipyfmcrybpsok';
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;
            $mail->setFrom('upekshana2000@gmail.com', 'Admin Verification');
            $mail->addReplyTo('upekshana2000@gmail.com', 'Admin Verification');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'mobile Admin Sign In Verification Code';
            $bodyContent = '<h1>Your Verification code is '.$verificationCode.'<h1/>';
            $mail->Body    = $bodyContent;

            if (!$mail->send()) {
                echo ("Verification code sending failed");
            } else {
                echo ("success");
            }

    }else{
        echo ("You are not an admin");
    }
    
}else{
    echo ("Please enter your email first");
}
