<?php

require "connection.php";

$email = $_POST["e"];

if (strlen($email) >= 100) {
    echo("Email must have less than 100 characters");
} else if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    echo("Invalid Email !");
}else{
    echo("Success");
}

?>