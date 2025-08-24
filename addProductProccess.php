<?php

session_start();
require "connection.php";

$email = $_SESSION["au"]["email"];

$category = $_POST["ca"];
$brand = $_POST["b"];
$model = $_POST["m"];
$title = $_POST["t"];
$condition = $_POST["con"];
$qty = $_POST["qty"];
$price = $_POST["cost"];
$delivery_colombo = $_POST["dwc"];
$delivery_out = $_POST["doc"];
$kf1 = $_POST["kf1"];
$kf2 = $_POST["kf2"];
$kf3 = $_POST["kf3"];
$kf4 = $_POST["kf4"];
$description = $_POST["desc"];

if ($category == 0) {
    echo ("Please select a Category");
} else if ($brand == 0) {
    echo ("Please select a Brand");
} else if ($model == 0) {
    echo ("Please select a Model");
} else if (empty($title)) {
    echo ("Please Enter a Title");
} else if (strlen($title <= 100)) {
    echo ("Title must be lower than 100 characters");
} else if ($condition == 0) {
    echo ("Please select a Condition");
} else if (empty($qty)) {
    echo ("Please Enter the Quantity.");
} else if ($qty == "0" | $qty == "e" | $qty < 0) {
    echo ("Invalid input for Quantity");
} else if (empty($price)) {
    echo ("Please Enter the Price.");
} else if (!is_numeric($price)) {
    echo ("Invalid input for Price");
} else if (empty($delivery_colombo)) {
    echo ("Please Enter the delivery fee within Colombo.");
} else if (empty($delivery_out)) {
    echo ("Please Enter the delivery fee out-of Colombo.");
}else if (!is_numeric($delivery_colombo)) {
    echo ("Invalid input for delivery fee");
} else if (!is_numeric($delivery_out)) {
    echo ("Invalid input for delivery fee");
} else if (empty($description)) {
    echo ("Please Enter a Description.");
} else {

    $bhm_rs = Database::search("SELECT * FROM `brand_has_model` WHERE `brand_id` = '" . $brand . "' AND `model_id` = '" . $model . "'");

    $brand_has_model_id;

    if ($bhm_rs->num_rows == 1) {

        $bhm_data = $bhm_rs->fetch_assoc();
        $brand_has_model_id = $bhm_data["id"];

    } else {

        Database::iud("INSERT INTO `brand_has_model`(`model_id`, `brand_id`) VALUES('" . $model . "', '" . $brand . "')");
        $brand_has_model_id = Database::$connection->insert_id;

    }

    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $date = $d->format("Y-m-d H:i:s");

    $status = 1;

    Database::iud("INSERT INTO `product`(`title`,`qty`,`price`,`delivery_fee_colombo`,`delivery_fee_other`,`kf_1`,`kf_2`,`kf_3`,`kf_4`,`description`,
    `datetime_added`,`category_id`,`brand_has_model_id`,`condition_id`,`status_id`) VALUES('".$title."','".$qty."','".$price."','".$delivery_colombo."','".$delivery_out."',
    '".$kf1."','".$kf2."','".$kf3."','".$kf4."','".$description."','".$date."','".$category."','".$brand_has_model_id."','".$condition."','".$status."')");

    echo ("Product added successfully");

    $product_id = Database::$connection->insert_id;

    $length = sizeof($_FILES);

    if ($length <=4 && $length > 0) {

        $allowed_img_extentions = array("image/jpg", "image/jpeg", "image/png", "image/svg+xml");

        for ($x = 0; $x < $length; $x++) {
            if (isset($_FILES["image" . $x])) {

                $img_file = $_FILES["image" . $x];
                $file_extention = $img_file["type"];

                if (in_array($file_extention, $allowed_img_extentions)) {

                    $new_img_extention;

                    if ($file_extention == "image/jpg") {
                        $new_img_extention = ".jpg";
                    } else if ($file_extention == "image/jpeg") {
                        $new_img_extention = ".jpeg";
                    } else if ($file_extention == "image/png") {
                        $new_img_extention = ".png";
                    } else if ($file_extention == "image/svg+xml") {
                        $new_img_extention = ".svg";
                    }

                    $file_name = "resource/product_images/" . $title . "_" . $x . "_" . uniqid() . $new_img_extention;
                    move_uploaded_file($img_file["tmp_name"], $file_name);

                    Database::iud("INSERT INTO `images`(`code`,`product_id`) VALUES ('" . $file_name . "','" . $product_id . "')");
                } else {
                    echo ("Invalid Image type");
                }
            }
        }

    } else {
        echo ("Please select 4 or less than 4 images");
    }
}
