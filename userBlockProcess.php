<?php

session_start();

require "connection.php";

if (isset($_GET["id"])) {

    $u_id = $_GET["id"];

    $user_rs = Database::search("SELECT * FROM `user` WHERE `id` = '" . $u_id . "'");
    $user_num = $user_rs->num_rows;

    if ($user_num == 1) {

        $user_data = $user_rs->fetch_assoc();

        if ($user_data["status"] == 1) {
            Database::iud("UPDATE `user` SET `status` = '2' WHERE `id` = '" . $u_id . "'");
            echo ("User Deactivated");
        } else if ($user_data["status"] == 2) {
            Database::iud("UPDATE `user` SET `status` = '1' WHERE `id` = '" . $u_id . "'");
            echo ("User Activated");
        }
    } else {
        echo ("Cannot find the User. Please try again later");
    }
} else {
    echo ("Something went wrong");
}
