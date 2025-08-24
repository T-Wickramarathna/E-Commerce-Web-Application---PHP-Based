<?php

require "connection.php";

$email = $_POST["e"];
$mobile = $_POST["m"];
$fname = $_POST["fn"];
$lname = $_POST["ln"];
$password = $_POST["pw"];
$repassword = $_POST["rpw"];

if (empty($email)) {
    echo("Please enter your Email !");
}else if (strlen($email) >= 100) {
    echo("Email must have less than 100 characters !");
}else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo("Invalid Email !");
}else if (empty($mobile)) {
    echo("Please enter your Mobile Number !");
}else if (strlen($mobile) != 10) {
    echo("Mobile must have 10 characters !");
}else if (!preg_match("/07[0,1,2,4,5,6,7,8][0-9]/",$mobile)) {
    echo("Invalid Mobile Number !");
}else if (empty($fname)) {
    echo("Please enter your First Name !");
}else if (strlen($fname) > 50) {
    echo("First Name must have less than 50 characters !");
}else if (empty($lname)) {
    echo("Please enter your Last Name");
}else if (strlen($lname) > 50) {
    echo("Last Name must have less than 50 characters !");
}else if (empty($password)) {
    echo("Please enter your Password");
}else if (strlen($password) < 5 || strlen($password) > 30) {
    echo("Password must be between 5 - 30 characters !");
}else if (empty($repassword)) {
    echo("Please re-enter your Password !");
}else if ($password != $repassword) {
    echo("Re-typed password does not match !");
}else{

    $rs = Database::search("SELECT * FROM `user` WHERE `email`='".$email."' OR `mobile`='".$mobile."'");
    $num = $rs->num_rows;

    if ($num > 0) {
        echo("User with this Email or Mobile Number already exist");
    }else{

        $date = new DateTime();
        $timeZone = new DateTimeZone("Asia/Colombo");
        $date->setTimezone($timeZone);
        $date_format = $date->format("Y-m-d H:i:s");

        Database::iud("INSERT INTO `user`(`email`,`fname`,`lname`,`mobile`,`password`,`joined_date`,`status`)
        VALUES('".$email."','".$fname."','".$lname."','".$mobile."','".$password."','".$date_format."','0')");

        echo("Success");

    }

}

?>