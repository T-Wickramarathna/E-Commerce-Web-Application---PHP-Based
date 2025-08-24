<?php

require "connection.php";

require "SMTP.php";
require "PHPMailer.php";
require "Exception.php";

use PHPMailer\PHPMailer\PHPMailer;

if (isset($_POST["e"])) {
    $email = $_POST["e"];

    $admin_rs = Database::search("SELECT * FROM `admin` WHERE `email` = '" . $email . "'");
    $admin_num = $admin_rs->num_rows;

    if ($admin_num > 0) {
        $code = uniqid();

        Database::iud("UPDATE `admin` SET `verification_code` = '".$code."' WHERE `email` = '" . $email . "'");

        $mail = new PHPMailer;
        $mail->IsSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'upekshana2000@gmail.com';  // mail eka yawana kenage email eka
        $mail->Password = 'nxzipyfmcrybpsok'; // mail eka yawana kenage password eka (two step verification eken passe hambena eka)
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;
        $mail->setFrom('upekshana2000@gmail.com', 'Admin Verification'); // mail eka yawana kenage email eka
        $mail->addReplyTo('upekshana2000@gmail.com', 'Admin Verification'); // mail eka yawana kenata ena reply eka
        $mail->addAddress($email); //Reciever ge email eka
        $mail->isHTML(true);
        $mail->Subject = 'BuyCam Admin Verification Code';
        $bodyContent = '<h2 style="color:black; font-family: "Quicksand";"> Your Verification Code is <span style="background-color:rgb(157, 66, 243); padding:5px;">'.$code.'</span> </h2>';
        $mail->Body    = $bodyContent;

        if(!$mail->send()){
            echo ('Verification code sending failed');
        }else{
            echo ("Success");
        }

    }else{
        echo("You are not a valid Admin");
    }

}else{
    echo("Something went wrong");
}
