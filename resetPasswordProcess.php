<?php

require "connection.php";

$email = $_POST["e"];
$newPw = $_POST["npw"];
$retypeNewPw = $_POST["rnpw"];
$vcode = $_POST["v"];

if (empty($email)) {
    echo("Cannot find an email address !");
}else if (empty($newPw)) {
    echo("Please enter your New Password !");
}else if (empty($retypeNewPw)) {
    echo("Please re-enter your Password !");
}else if (strlen($newPw) < 5 || strlen($newPw) > 30) {
    echo("New Password must be between 5 - 30 characters !");
}else if ($newPw != $retypeNewPw) {
    echo("Re-typed password does not match !");
}else if (empty($vcode)) {
    echo("Please enter your Verification Code !");
}else{

    $rs = Database::search("SELECT * FROM `user` WHERE `email`='".$email."' AND `verification_code`='".$vcode."'");
    $num = $rs->num_rows;

    if ($num == 1) {
    
        Database::iud("UPDATE `user` SET `password`='".$newPw."' WHERE `email`='".$email."'");
        echo("Success");

    }else{
        echo("Invalide Email or Verification Code");
    }

}

?>