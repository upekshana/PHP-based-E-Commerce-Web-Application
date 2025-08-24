<?php

require "connection.php";

require "SMTP.php";
require "PHPMailer.php";
require "Exception.php";

use PHPMailer\PHPMailer\PHPMailer;

if(isset($_GET["email"])){

    $email = $_GET["email"];

    $user_rs = Database::search("SELECT * FROM `user` WHERE `email`='".$email."'");
    $user_num = $user_rs->num_rows;

    if($user_num == 1){

        $verificationCode = uniqid();

        Database::iud("UPDATE `user` SET `verification_code`='".$verificationCode."' WHERE `email`='".$email."'");

        $mail = new PHPMailer;
            $mail->IsSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'upekshana2000@gmail.com';
            $mail->Password = 'nxzipyfmcrybpsok';
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;
            $mail->setFrom('upekshana2000@gmail.com', 'Reset Password');
            $mail->addReplyTo('upekshana2000@gmail.com', 'Reset Password');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'mobile Forgot Password Verification Code';
            $bodyContent = '<h1>Your Verification code is '.$verificationCode.'<h1/>';
            $mail->Body    = $bodyContent;

            if (!$mail->send()) {
                echo 'Verification code sending failed';
            } else {
                echo 'success';
            }

    }else{
        echo ("Invalid email address");
    }
}

?>