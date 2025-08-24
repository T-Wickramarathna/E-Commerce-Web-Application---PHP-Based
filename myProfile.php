<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />

    <link rel="icon" href="resource/logo.png">

    <title>My Profile | BuyCam</title>

</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <?php include "header.php";

            require "connection.php";

            if (isset($_SESSION["u"])) {

                $email = $_SESSION["u"]["email"];

                $details_rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $email . "'");

                $address_rs = Database::search("SELECT * FROM `user_has_address` INNER JOIN `city` ON 
                user_has_address.city_id=city.id INNER JOIN `district` ON 
                city.district_id=district.id INNER JOIN `province` ON 
                district.province_id=province.id WHERE `user_email`='" . $email . "'");

                $data = $details_rs->fetch_assoc();
                $address_data = $address_rs->fetch_assoc();

            ?>

                <!-- Carousel -->
                <div class="col-12">
                    <div class="row">

                        <div id="carouselExampleAutoplaying" class="carousel slide m-0 p-0 d-lg-block d-none" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="resource/profileCarousel.jpg" class="d-block w-100 profileCarousel-img" />
                                    <div class="carousel-caption d-none d-md-block myProfile-caption text-start">
                                        <h4 class="poster-title text-dark">My Account</h4>
                                        <h5 class="text-black-50 fw-bold">Welcome <?php echo ($data["fname"]) . " " . ($data["lname"]); ?></h5>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- Carousel -->

                <div class="col-12" style="background-color: #f2f2f2;">
                    <div class="row">

                        <div class="col-3 mt-3 mb-3">
                            <div class="row ps-2 pe-2">

                                <div class="col-12 rounded bg-white" style="box-shadow: #b4b4b2 0px 0px 5px 5px">
                                    <div class="row p-2">
                                        <div class="nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                            <button class="nav-link active text-start fs-5" id="v-pills-home-tab" data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home" aria-selected="true"><i class="bi bi-person-circle fs-5"></i> Profile</button>
                                            <button class="nav-link text-start fs-5" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="false"><i class="bi bi-pen-fill fs-5"></i> Edit Profile</button>
                                            <button class="nav-link text-start fs-5" id="v-pills-messages-tab" data-bs-toggle="pill" data-bs-target="#v-pills-messages" type="button" role="tab" aria-controls="v-pills-messages" aria-selected="false"><i class="bi bi-heart-fill fs-5"></i> Wishlist</button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-9 mt-3 mb-3">
                            <div class="row ps-2 pe-2">

                                <div class="col-12 rounded bg-white" style="box-shadow: #b4b4b2 0px 0px 5px 5px">
                                    <div class="row p-2">
                                        <div class="tab-content" id="v-pills-tabContent">
                                            <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab" tabindex="0">
                                                <div class="col-12">
                                                    <div class="row">

                                                        <div class="col-12">
                                                            <h5>Profile Information</h5>
                                                            <hr />
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="row p-3">

                                                                <div class="col-6">
                                                                    <label class="form-lable">First Name</label>
                                                                    <input type="text" class="form-control border-0 border-bottom" value="<?php echo ($data["fname"]); ?>" readonly />
                                                                </div>

                                                                <div class="col-6">
                                                                    <label class="form-lable">Last Name</label>
                                                                    <input type="text" class="form-control border-0 border-bottom" value="<?php echo ($data["lname"]); ?>" readonly />
                                                                </div>

                                                                <div class="col-12 mt-2">
                                                                    <label class="form-lable">Mobile</label>
                                                                    <input type="text" class="form-control border-0 border-bottom" value="<?php echo ($data["mobile"]); ?>" readonly />
                                                                </div>

                                                                <div class="col-12 mt-2">
                                                                    <label for="form-lable">Password</label>
                                                                    <div class="input-group mb-3">
                                                                        <input type="password" class="form-control border-0 border-bottom" value="<?php echo ($data["password"]); ?>" readonly id="password" />
                                                                        <span class="input-group-text btn btn-primary" id="passwordIcon" onclick="showProfilePw(password,passwordIcon);">
                                                                            <i class="bi bi-eye-fill text-white"></i>
                                                                        </span>
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 mt-2">
                                                                    <label class="form-lable">Email</label>
                                                                    <input type="email" class="form-control border-0 border-bottom" value="<?php echo ($data["email"]); ?>" readonly />
                                                                </div>

                                                                <?php

                                                                if (!empty($address_data["line_1"])) {
                                                                ?>
                                                                    <div class="col-12 mt-2">
                                                                        <label class="form-lable">Address line 1</label>
                                                                        <input type="text" class="form-control border-0 border-bottom" value="<?php echo ($address_data["line_1"]); ?>" readonly />
                                                                    </div>
                                                                <?php
                                                                } else {
                                                                ?>
                                                                    <div class="col-12 mt-2">
                                                                        <label class="form-lable">Address line 1</label>
                                                                        <input type="text" class="form-control border-0 border-bottom" readonly />
                                                                    </div>
                                                                <?php

                                                                }

                                                                if (!empty($address_data["line_2"])) {
                                                                ?>
                                                                    <div class="col-12 mt-2">
                                                                        <label class="form-lable">Address line 2</label>
                                                                        <input type="text" class="form-control border-0 border-bottom" value="<?php echo ($address_data["line_2"]); ?>" readonly />
                                                                    </div>
                                                                <?php
                                                                } else {
                                                                ?>
                                                                    <div class="col-12 mt-2">
                                                                        <label class="form-lable">Address line 2</label>
                                                                        <input type="text" class="form-control border-0 border-bottom" readonly />
                                                                    </div>
                                                                <?php
                                                                }

                                                                $province_rs = Database::search("SELECT * FROM `province`");
                                                                $district_rs = Database::search("SELECT * FROM `district`");
                                                                $city_rs = Database::search("SELECT * FROM `city`");

                                                                ?>

                                                                <div class="col-6 mt-2">
                                                                    <label class="form-lable">Province</label>
                                                                    <select class="form-select border-0 border-bottom" readonly>
                                                                        <option value="0"> Select Province </option>

                                                                        <?php

                                                                        $province_num = $province_rs->num_rows;

                                                                        for ($x = 0; $x < $province_num; $x++) {
                                                                            $province_data = $province_rs->fetch_assoc();

                                                                        ?>
                                                                            <option value="<?php echo ($province_data["id"]); ?>" <?php if (!empty($address_data["province_id"])) {
                                                                                                                                        if ($province_data["id"] == $address_data["province_id"]) { ?>selected<?php }
                                                                                                                                                                                                        } ?>>
                                                                                <?php echo ($province_data["name"]); ?>
                                                                            </option>
                                                                        <?php
                                                                        }

                                                                        ?>

                                                                    </select>
                                                                </div>

                                                                <div class="col-6 mt-2">
                                                                    <label class="form-lable">District</label>
                                                                    <select class="form-select border-0 border-bottom" readonly>
                                                                        <option value="0"> Select District </option>

                                                                        <?php

                                                                        $district_num = $district_rs->num_rows;

                                                                        for ($x = 0; $x < $district_num; $x++) {
                                                                            $district_data = $district_rs->fetch_assoc();

                                                                        ?>
                                                                            <option value="<?php echo ($district_data["id"]); ?>" <?php
                                                                                                                                    if (!empty($address_data["district_id"])) {

                                                                                                                                        if ($district_data["id"] == $address_data["district_id"]) {
                                                                                                                                    ?>selected<?php
                                                                                                                                            }
                                                                                                                                        } ?>><?php echo ($district_data["name"]); ?>
                                                                            </option>
                                                                        <?php
                                                                        }

                                                                        ?>

                                                                    </select>
                                                                </div>

                                                                <div class="col-6 mt-2">
                                                                    <label class="form-lable">City</label>
                                                                    <select class="form-select border-0 border-bottom" readonly>
                                                                        <option value="0"> Select City </option>

                                                                        <?php

                                                                        $city_num = $city_rs->num_rows;

                                                                        for ($x = 0; $x < $city_num; $x++) {
                                                                            $city_data = $city_rs->fetch_assoc();

                                                                        ?>
                                                                            <option value="<?php echo ($city_data["id"]); ?>" <?php
                                                                                                                                if (!empty($address_data["city_id"])) {

                                                                                                                                    if ($city_data["id"] == $address_data["city_id"]) {
                                                                                                                                ?>selected<?php
                                                                                                                                        }
                                                                                                                                    } ?>><?php echo ($city_data["name"]); ?>
                                                                            </option>
                                                                        <?php
                                                                        }

                                                                        ?>

                                                                    </select>
                                                                </div>

                                                                <?php

                                                                if (!empty($address_data["postal_code"])) {
                                                                ?>
                                                                    <div class="col-6 mt-2">
                                                                        <label class="form-lable border-0 border-bottom">Postel Code</label>
                                                                        <input type="text" class="form-control" value="<?php echo ($address_data["postal_code"]); ?>" readonly />
                                                                    </div>

                                                                <?php
                                                                } else {
                                                                ?>
                                                                    <div class="col-6 mt-2">
                                                                        <label class="form-lable border-0 border-bottom">Postel Code</label>
                                                                        <input type="text" class="form-control" readonly />
                                                                    </div>
                                                                <?php
                                                                }

                                                                ?>

                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab" tabindex="0">
                                                <div class="col-12">
                                                    <div class="row">

                                                        <div class="col-12">
                                                            <h5>Edit Profile</h5>
                                                            <hr />
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="row p-3">

                                                                <div class="col-6">
                                                                    <label class="form-lable">First Name</label>
                                                                    <input type="text" class="form-control border-0 border-bottom" value="<?php echo ($data["fname"]); ?>" id="fname" />
                                                                </div>

                                                                <div class="col-6">
                                                                    <label class="form-lable">Last Name</label>
                                                                    <input type="text" class="form-control border-0 border-bottom" value="<?php echo ($data["lname"]); ?>" id="lname" />
                                                                </div>

                                                                <div class="col-12 mt-2">
                                                                    <label class="form-lable">Mobile</label>
                                                                    <input type="text" class="form-control border-0 border-bottom" value="<?php echo ($data["mobile"]); ?>" id="mobile" />
                                                                </div>

                                                                <div class="col-12 mt-2">
                                                                    <label for="form-lable">Password</label>
                                                                    <div class="input-group mb-3">
                                                                        <input type="password" class="form-control border-0 border-bottom" value="<?php echo ($data["password"]); ?>" readonly id="password2" />
                                                                        <span class="input-group-text btn btn-primary" id="passwordIcon2" onclick="showProfilePw(password2,passwordIcon);">
                                                                            <i class="bi bi-eye-fill text-white"></i>
                                                                        </span>
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 mt-2">
                                                                    <label class="form-lable">Email</label>
                                                                    <input type="email" class="form-control border-0 border-bottom" value="<?php echo ($data["email"]); ?>" readonly />
                                                                </div>

                                                                <?php

                                                                if (!empty($address_data["line_1"])) {
                                                                ?>
                                                                    <div class="col-12 mt-2">
                                                                        <label class="form-lable">Address line 1</label>
                                                                        <input type="text" class="form-control border-0 border-bottom" id="line1" value="<?php echo ($address_data["line_1"]); ?>" />
                                                                    </div>
                                                                <?php
                                                                } else {
                                                                ?>
                                                                    <div class="col-12 mt-2">
                                                                        <label class="form-lable">Address line 1</label>
                                                                        <input type="text" class="form-control border-0 border-bottom" id="line1" />
                                                                    </div>
                                                                <?php

                                                                }

                                                                if (!empty($address_data["line_2"])) {
                                                                ?>
                                                                    <div class="col-12 mt-2">
                                                                        <label class="form-lable">Address line 2</label>
                                                                        <input type="text" class="form-control border-0 border-bottom" id="line2" value="<?php echo ($address_data["line_2"]); ?>" />
                                                                    </div>
                                                                <?php
                                                                } else {
                                                                ?>
                                                                    <div class="col-12 mt-2">
                                                                        <label class="form-lable">Address line 2</label>
                                                                        <input type="text" class="form-control border-0 border-bottom" id="line2" />
                                                                    </div>
                                                                <?php
                                                                }

                                                                $province_rs = Database::search("SELECT * FROM `province`");
                                                                $district_rs = Database::search("SELECT * FROM `district`");
                                                                $city_rs = Database::search("SELECT * FROM `city`");

                                                                ?>

                                                                <div class="col-6 mt-2">
                                                                    <label class="form-lable">Province</label>
                                                                    <select class="form-select border-0 border-bottom" id="province">
                                                                        <option value="0"> Select Province </option>

                                                                        <?php

                                                                        $province_num = $province_rs->num_rows;

                                                                        for ($x = 0; $x < $province_num; $x++) {
                                                                            $province_data = $province_rs->fetch_assoc();

                                                                        ?>
                                                                            <option value="<?php echo ($province_data["id"]); ?>" <?php if (!empty($address_data["province_id"])) {
                                                                                                                                        if ($province_data["id"] == $address_data["province_id"]) { ?>selected<?php }
                                                                                                                                                                                                        } ?>>
                                                                                <?php echo ($province_data["name"]); ?>
                                                                            </option>
                                                                        <?php
                                                                        }

                                                                        ?>

                                                                    </select>
                                                                </div>

                                                                <div class="col-6 mt-2">
                                                                    <label class="form-lable">District</label>
                                                                    <select class="form-select border-0 border-bottom" id="district">
                                                                        <option value="0"> Select District </option>

                                                                        <?php

                                                                        $district_num = $district_rs->num_rows;

                                                                        for ($x = 0; $x < $district_num; $x++) {
                                                                            $district_data = $district_rs->fetch_assoc();

                                                                        ?>
                                                                            <option value="<?php echo ($district_data["id"]); ?>" <?php
                                                                                                                                    if (!empty($address_data["district_id"])) {

                                                                                                                                        if ($district_data["id"] == $address_data["district_id"]) {
                                                                                                                                    ?>selected<?php
                                                                                                                                            }
                                                                                                                                        } ?>><?php echo ($district_data["name"]); ?>
                                                                            </option>
                                                                        <?php
                                                                        }

                                                                        ?>

                                                                    </select>
                                                                </div>

                                                                <div class="col-6 mt-2">
                                                                    <label class="form-lable">City</label>
                                                                    <select class="form-select border-0 border-bottom" id="city">
                                                                        <option value="0"> Select City </option>

                                                                        <?php

                                                                        $city_num = $city_rs->num_rows;

                                                                        for ($x = 0; $x < $city_num; $x++) {
                                                                            $city_data = $city_rs->fetch_assoc();

                                                                        ?>
                                                                            <option value="<?php echo ($city_data["id"]); ?>" <?php
                                                                                                                                if (!empty($address_data["city_id"])) {

                                                                                                                                    if ($city_data["id"] == $address_data["city_id"]) {
                                                                                                                                ?>selected<?php
                                                                                                                                        }
                                                                                                                                    } ?>><?php echo ($city_data["name"]); ?>
                                                                            </option>
                                                                        <?php
                                                                        }

                                                                        ?>

                                                                    </select>
                                                                </div>

                                                                <?php

                                                                if (!empty($address_data["postal_code"])) {
                                                                ?>
                                                                    <div class="col-6 mt-2">
                                                                        <label class="form-lable border-0 border-bottom">Postel Code</label>
                                                                        <input type="text" class="form-control" value="<?php echo ($address_data["postal_code"]); ?>" readonly id="pcode" />
                                                                    </div>

                                                                <?php
                                                                } else {
                                                                ?>
                                                                    <div class="col-6 mt-2">
                                                                        <label class="form-lable border-0 border-bottom">Postel Code</label>
                                                                        <input type="text" class="form-control" id="pcode" />
                                                                    </div>
                                                                <?php
                                                                }

                                                                ?>

                                                                <hr class="mt-2" />

                                                                <div class="col-2 d-grid">
                                                                    <button class="btn btn-outline-warning fw-bold fs-5" onclick="saveProfile()">Save</button>
                                                                </div>

                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="v-pills-messages" role="tabpanel" aria-labelledby="v-pills-messages-tab" tabindex="0">
                                                <div class="col-12">
                                                    <div class="row p-2">

                                                        <?php

                                                        $watch_rs = Database::search("SELECT * FROM `watchlist` WHERE `user_email` = '" . $email . "'");
                                                        $watch_num = $watch_rs->num_rows;

                                                        if ($watch_num == 0) {

                                                        ?>
                                                            <!-- Empty -->
                                                            <div class="col-12 d-flex justify-content-center align-items-center" style="border: 2px dashed green;">
                                                                <div class="row p-2">
                                                                    <h2>You have no items in your Wishlist yet</h2>
                                                                </div>
                                                            </div>
                                                            <!-- Empty -->
                                                        <?php
                                                        } else {
                                                        ?>

                                                            <!-- Product -->
                                                            <div class="col-12">
                                                                <div class="row">

                                                                    <?php

                                                                    for ($x = 0; $x < $watch_num; $x++) {
                                                                        $watch_data = $watch_rs->fetch_assoc();
                                                                    ?>

                                                                        <div class="card mb-3 border-0 card-item">
                                                                            <div class="row g-0 p-3">
                                                                                <div class="col-md-3">
                                                                                    <img src="resource/canon/canon_6d.jpg" class="img-fluid rounded-start" style="height: 200px;" />
                                                                                </div>
                                                                                <div class="col-md-9">
                                                                                    <div class="row">
                                                                                        <div class="col-8">
                                                                                            <div class="row">

                                                                                                <?php

                                                                                                $product_rs = Database::search("SELECT * FROM `product` WHERE `id` = '" . $watch_data["product_id"] . "'");
                                                                                                $product_data = $product_rs->fetch_assoc();

                                                                                                ?>

                                                                                                <h4 class="card-title fw-bold text-dark"><?php echo ($product_data["title"]); ?></h4>
                                                                                                <span class="mt-3 fs-6 fw-bold text-black-50">Key Features</span>
                                                                                                <ul>
                                                                                                    <li class="text-black-50 <?php if (empty($product_data["kf_1"])) {
                                                                                                                                    echo ("d-none");
                                                                                                                                } else {
                                                                                                                                    echo ("d-block");
                                                                                                                                } ?>"><?php echo ($product_data["kf_1"]); ?></li>
                                                                                                    <li class="text-black-50 <?php if (empty($product_data["kf_2"])) {
                                                                                                                                    echo ("d-none");
                                                                                                                                } else {
                                                                                                                                    echo ("d-block");
                                                                                                                                } ?>"><?php echo ($product_data["kf_2"]); ?></li>
                                                                                                    <li class="text-black-50 <?php if (empty($product_data["kf_3"])) {
                                                                                                                                    echo ("d-none");
                                                                                                                                } else {
                                                                                                                                    echo ("d-block");
                                                                                                                                } ?>"><?php echo ($product_data["kf_3"]); ?></li>
                                                                                                    <li class="text-black-50 <?php if (empty($product_data["kf_4"])) {
                                                                                                                                    echo ("d-none");
                                                                                                                                } else {
                                                                                                                                    echo ("d-block");
                                                                                                                                } ?>"><?php echo ($product_data["kf_4"]); ?></li>
                                                                                                </ul>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-4">
                                                                                            <div class="row text-start">

                                                                                                <?php

                                                                                                $price = $product_data["price"];
                                                                                                $adding_price = ($price / 100) * 5;
                                                                                                $new_price = $price + $adding_price;
                                                                                                $difference = $new_price - $price;
                                                                                                $percentage = ($difference / $price) * 100;

                                                                                                ?>

                                                                                                <span class="fs-4 fw-bold text-dark">Rs. <?php echo ($product_data["price"]); ?>.00</span>
                                                                                                <span class="fs-6 text-black-50 text-decoration-line-through">Rs. <?php echo ($new_price); ?>.00</span>
                                                                                                <span class="text-info">You save <span class="fs-5 fw-bold text-info"> Rs. <?php echo ($difference); ?> .00 (<?php echo ($percentage); ?>%)</span></span> <br />
                                                                                                <div class="col-12 mt-2 d-grid">
                                                                                                    <button class="btn btn-outline-success" onclick="addToCart(<?php echo ($product_data['id']); ?>);">Add To Cart</button>
                                                                                                </div>
                                                                                                <div class="col-12 mt-2 d-grid">
                                                                                                    <button class="btn btn-outline-danger" onclick="removeFromWatchlist(<?php echo ($watch_data['id']); ?>);">Remove from Wishlist</button>
                                                                                                </div>
                                                                                                <span class="fs-5 fw-bold" style="color: #d18800;">In Stock</span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                    <?php
                                                                    }
                                                                    ?>

                                                                </div>
                                                            </div>
                                                            <!-- Product -->

                                                        <?php
                                                        }
                                                        ?>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

            <?php

            } else {
                echo ("Please Log In First !");
            }

            ?>

            <?php include "footer.php"; ?>

        </div>
    </div>

    <script src="script.js"></script>
    <script src="bootstrap.bundle.js"></script>
</body>

</html>