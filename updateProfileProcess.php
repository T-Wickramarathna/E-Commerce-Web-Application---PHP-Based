<?php

session_start();

require "connection.php";

if (isset($_SESSION["u"])) {

    $fname = $_POST["fn"];
    $lname = $_POST["ln"];
    $mobile = $_POST["m"];
    $line1 = $_POST["l1"];
    $line2 = $_POST["l2"];
    $province = $_POST["p"];
    $district = $_POST["d"];
    $city = $_POST["c"];
    $pcode = $_POST["pc"];

    Database::iud("UPDATE `user` SET `fname`='".$fname."', `lname`='".$lname."', `mobile`='".$mobile."'
    WHERE `email`='".$_SESSION["u"]["email"]."'");

    $address_rs = Database::search("SELECT * FROM `user_has_address` WHERE 
    `user_email`='" . $_SESSION["u"]["email"] . "'");
    $address_num = $address_rs->num_rows;

    if ($address_num == 1) {
        
        Database::iud("UPDATE `user_has_address` SET `line_1`='".$line1."', `line_2`='".$line2."',
        `city_id`='".$city."', `postal_code`='".$pcode."'");

    }else{

        Database::iud("INSERT INTO `user_has_address` (`line_1`, `line_2`,`user_email`, `city_id`, `postal_code`)
        VALUES ('".$line1."','".$line2."','" . $_SESSION["u"]["email"] . "','".$city."','".$pcode."')");

    }

    echo("Profile Update Success !");

} else {

    echo ("Please log in first");
}
