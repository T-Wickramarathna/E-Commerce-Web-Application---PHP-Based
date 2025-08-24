<?php
session_start();
require "connection.php";

$uname = $_POST["un"];
$password = $_POST["pw"];
$rememberme = $_POST["rme"];

if (empty($uname)) {
    echo("Please enter your Email !");
}else if (strlen($uname) > 100) {
    echo("Email must have less than 100 characters !");
}else if (!filter_var($uname, FILTER_VALIDATE_EMAIL)) {
    echo("Invalid Email !");
}else if (empty($password)) {
    echo("Please enter your Password !");
}else if (strlen($password) < 5 || strlen($password) > 30) {
    echo("Password must be between 5 - 30 characters !");
}else{

    $rs = Database::search("SELECT * FROM `user` WHERE `email`='".$uname."' AND
    `password`='".$password."'");
    $num = $rs->num_rows;
    
    if ($num == 1) {
        
        $data = $rs->fetch_assoc();
        $_SESSION["u"] = $data;
        echo("Success");

        if($rememberme == "true"){
            setcookie("uname", $uname, time()+ (60*60*24*365));
            setcookie("password", $password, time()+ (60*60*24*365));
        }else {
            setcookie("uname", "", -1);
            setcookie("password", "", -1);
        }

    }else{
        echo("Invalid Email or Password !");
    }


}

?>