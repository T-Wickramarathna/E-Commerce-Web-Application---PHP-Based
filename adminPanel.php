<?php

session_start();
require "connection.php";

if (isset($_SESSION["au"])) {

    $email = $_SESSION["au"]["email"];

?>

    <!DOCTYPE html>

    <html>

    <head>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="bootstrap.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
        <link rel="stylesheet" href="style.css" />

        <link rel="icon" href="resource/logo.png">

        <title>Admin Panel | BuyCam</title>

    </head>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>

    <body>

        <div class="container-fluid">
            <div class="row">

                <?php include "adminHeader.php"; ?>

                <div class="col-2 vh-100 d-none d-lg-block" style="background-color: rgba(218, 213, 213, 0.753);">
                    <div class="row p-2">

                        <div class="col-12 mt-1 rounded adminOption">
                            <div class="row p-1">

                                <h3 class="text-center">Admin Option</h3>

                                <div class="col-12">
                                    <hr class="border-2" />
                                </div>

                                <ul class="nav flex-column nav-pills me-3 gap-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                    <li class="nav-item col-12">
                                        <a class="nav-link active text text-start" id="v-pills-home-tab" data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home" aria-selected="true">
                                            <div class="row">
                                                <div class="col-2 border-end border-2">
                                                    <span><i class="bi bi-speedometer2"></i></span>
                                                </div>
                                                <div class="col-10">
                                                    <span>Dashboard</span>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-item col-12 adminHover">
                                        <a class="nav-link text-start" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="false">
                                            <div class="row">
                                                <div class="col-2 border-end border-2">
                                                    <span><i class="bi bi-camera-fill"></i></span>
                                                </div>
                                                <div class="col-10">
                                                    <span>Products</span>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-item col-12 adminHover">
                                        <a class="nav-link text-start" id="v-pills-messages-tab" data-bs-toggle="pill" data-bs-target="#v-pills-messages" type="button" role="tab" aria-controls="v-pills-messages" aria-selected="false">
                                            <div class="row">
                                                <div class="col-2 border-end border-2">
                                                    <span><i class="bi bi-people-fill"></i></span>
                                                </div>
                                                <div class="col-10">
                                                    <span>Users</span>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-item col-12 adminHover">
                                        <a class="nav-link text-start" id="v-pills-settings-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settings" type="button" role="tab" aria-controls="v-pills-settings" aria-selected="false">
                                            <div class="row">
                                                <div class="col-2 border-end border-2">
                                                    <span><i class="bi bi-clock-history"></i></span>
                                                </div>
                                                <div class="col-10">
                                                    <span>Selling History</span>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                </ul>

                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-12 col-lg-10" style="background-color: rgb(245,247,255);">
                    <div class="row">

                        <div class="tab-content" id="v-pills-tabContent">

                            <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab" tabindex="0">
                                <!-- Dashboard -->
                                <div class="col-12" id="dashboard">
                                    <div class="row p-2">

                                        <div class="col-12 bg-white rounded">
                                            <div class="row p-2">

                                                <div class="col-12 col-lg-6">
                                                    <div class="row">
                                                        <span class="fs-2">Welcome Theekshana</span>
                                                        <span>All systems are running smoothly !</span>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-12 mt-2">
                                            <div class="row">

                                                <div class="col-lg-6 col-12">
                                                    <div class="row">

                                                        <div class="col-12 adminDivM mt-2">
                                                            <div class="row p-3">

                                                                <?php

                                                                $photography_rs = Database::search("SELECT * FROM `product` WHERE `category_id`=1");
                                                                $photography_num = $photography_rs->num_rows;

                                                                $videography_rs = Database::search("SELECT * FROM `product` WHERE `category_id`=2");
                                                                $videography_num = $videography_rs->num_rows;

                                                                $drones_rs = Database::search("SELECT * FROM `product` WHERE `category_id`=4");
                                                                $drones_num = $drones_rs->num_rows;

                                                                $lens_rs = Database::search("SELECT * FROM `product` WHERE `category_id`=3");
                                                                $lens_num = $lens_rs->num_rows;

                                                                $lighting_rs = Database::search("SELECT * FROM `product` WHERE `category_id`=5");
                                                                $lighting_num = $lighting_rs->num_rows;

                                                                $optics_rs = Database::search("SELECT * FROM `product` WHERE `category_id`=6");
                                                                $optics_num = $optics_rs->num_rows;

                                                                ?>

                                                                <canvas id="myChart" style="width:100%;max-width:600px"></canvas>

                                                                <script>
                                                                    var xValues = ["Cameras", "Video Cameras", "Drones", "Lenses", "Lighting", "Optics"];
                                                                    var yValues = [<?php echo ($photography_num); ?>, <?php echo ($videography_num); ?>, <?php echo ($drones_num); ?>, <?php echo ($lens_num); ?>, <?php echo ($lighting_num); ?>, <?php echo ($optics_num); ?>];
                                                                    var barColors = [
                                                                        "#b91d47",
                                                                        "#00aba9",
                                                                        "#2b5797",
                                                                        "#e8c3b9",
                                                                        "#fed361",
                                                                        "#a0a1a1"
                                                                    ];

                                                                    new Chart("myChart", {
                                                                        type: "pie",
                                                                        data: {
                                                                            labels: xValues,
                                                                            datasets: [{
                                                                                backgroundColor: barColors,
                                                                                data: yValues
                                                                            }]
                                                                        },
                                                                        options: {
                                                                            title: {
                                                                                display: true,
                                                                                text: "Total Active Products"
                                                                            }
                                                                        }
                                                                    });
                                                                </script>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-6 col-12">
                                                    <div class="row">

                                                        <div class="col-6 mt-2">
                                                            <div class="col-12 d-flex justify-content-center adminDiv1" style="height: 135px;">
                                                                <div class="row p-3 align-content-center">

                                                                    <h4 class="fs-4">Camera Details</h4>
                                                                    <span class="fs-6"><?php echo ($photography_num); ?> Cameras active</span>
                                                                    <!-- <span class="fs-6">1 Pending</span> -->
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-6 mt-2">
                                                            <div class="col-12 d-flex justify-content-center adminDiv2" style="height: 135px;">
                                                                <div class="row p-3 align-content-center">

                                                                    <h4 class="fs-4">Video Camera Details</h4>
                                                                    <span class="fs-6"><?php echo ($videography_num); ?> Video Cameras active</span>
                                                                    <!-- <span class="fs-6">1 Pending</span> -->
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-6 mt-2">
                                                            <div class="col-12 adminDiv3 d-flex justify-content-center" style="height: 135px;">
                                                                <div class="row p-3 align-content-center">

                                                                    <h4 class="fs-4">Drone Details</h4>
                                                                    <span class="fs-6"><?php echo ($drones_num); ?> Drones active</span>
                                                                    <!-- <span class="fs-6">1 Pending</span> -->
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-6 mt-2">
                                                            <div class="col-12 adminDiv4 d-flex justify-content-center" style="height: 135px;">
                                                                <div class="row p-3 align-content-center">

                                                                    <h4 class="fs-4">Lignting Details</h4>
                                                                    <span class="fs-6"><?php echo ($lighting_num); ?> Products active</span>
                                                                    <!-- <span class="fs-6">1 Pending</span> -->
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-6 mt-2">
                                                            <div class="col-12 d-flex justify-content-center adminDiv5" style="height: 135px;">
                                                                <div class="row p-3 align-content-center">

                                                                    <h4 class="fs-4">Lens Details</h4>
                                                                    <span class="fs-6"><?php echo ($lens_num); ?> Lenses active</span>
                                                                    <!-- <span class="fs-6">1 Pending</span> -->
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-6 mt-2">
                                                            <div class="col-12 d-flex justify-content-center adminDiv6" style="height: 135px;">
                                                                <div class="row p-3 align-content-center">

                                                                    <h4 class="fs-4">Optics Details</h4>
                                                                    <span class="fs-6"><?php echo ($optics_num); ?> Optics active</span>
                                                                    <!-- <span class="fs-6">1 Pending</span> -->
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>

                                                <?php
                                                
                                                $users = Database::search("SELECT * FROM `user`");
                                                $users_num = $users->num_rows;

                                                $product = Database::search("SELECT * FROM `product`");
                                                $product_num = $product->num_rows;

                                                $sellings = Database::search("SELECT * FROM `recent`");
                                                $selling_num = $sellings->num_rows;

                                                ?>

                                                <div class="col-12 mt-3 d-flex justify-content-center">
                                                    <div class="col-12 p-3 adminDivM">
                                                        <div class="row">

                                                            <div class="col-4 mt-2">
                                                                <div class="col-12 d-flex justify-content-center adminDiv7" style="height: 135px;">
                                                                    <div class="row p-3 align-content-center">
                                                                        <h4 class="fs-4">Total Users</h4>
                                                                        <span class="fs-4"><?php echo ($users_num); ?> Users active</span>
                                                                        <!-- <span class="fs-6">1 Pending</span> -->
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-4 mt-2">
                                                                <div class="col-12 d-flex justify-content-center adminDiv7" style="height: 135px;">
                                                                    <div class="row p-2 align-content-center">

                                                                        <h4 class="fs-4">Total Products</h4>
                                                                        <span class="fs-4"><?php echo ($product_num); ?> Products active</span>
                                                                        <!-- <span class="fs-6">1 Pending</span> -->

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-4 mt-2">
                                                                <div class="col-12 d-flex justify-content-center adminDiv7" style="height: 135px;">
                                                                    <div class="row p-3 align-content-center">

                                                                        <h4 class="fs-4">Total Sellings</h4>
                                                                        <span class="fs-4"><?php echo ($selling_num); ?> Sellings</span>
                                                                        <!-- <span class="fs-6">1 Pending</span> -->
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
                                <!-- Dashboard -->
                            </div>

                            <div class="tab-pane fade col-12" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab" tabindex="0">
                                <div class="row">

                                    <div class="col-12">
                                        <div class="row p-2">

                                            <div class="col-12" style="border: 2px dashed green; ">
                                                <div class="row p-2">
                                                    <div class="offset-6 col-6 d-grid">
                                                        <button class="btn btn-outline-warning text-dark fs-5 fw-bold" onclick="window.location='addProduct.php';">Add Product <i class="bi bi-plus-square-fill fs-5"></i></button>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-12">
                                        <div class="row p-2">

                                            <div class="col-12 rounded bg-white">
                                                <div class="row">
                                                    <!-- Filter -->

                                                    <div class="col-12" id="filters">
                                                        <div class="row">

                                                            <div class="col-12 mt-2">
                                                                <div class="row">
                                                                    <div class="col-6 text-start">
                                                                        <label class="form-lable fs-5 fw-bold ms-2">Filters</label>
                                                                    </div>
                                                                    <div class="col-6 text-end">
                                                                        <label class="form-lable text-danger fs-5 fw-bold me-2" style="cursor: pointer;" onclick="clearSort();">Clear</label>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-12 mt-2">
                                                                <div class="row">
                                                                    <div class="col-12">
                                                                        <input type="text" placeholder="Search..." class="form-control" id="s" />
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-12 mt-3">
                                                                <label class="form-lable fw-bold">Active Time</label>
                                                            </div>

                                                            <div class="col-12">
                                                                <hr style="width: 80%;">
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="r1" id="n">
                                                                    <label class="form-check-label" for="n">
                                                                        Newest to Oldest
                                                                    </label>
                                                                </div>
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="r1" id="o">
                                                                    <label class="form-check-label" for="o">
                                                                        Oldest to Newest
                                                                    </label>
                                                                </div>
                                                            </div>

                                                            <div class="col-12 mt-3">
                                                                <label class="form-lable fw-bold">By Quantity</label>
                                                            </div>

                                                            <div class="col-12">
                                                                <hr style="width: 80%;">
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="r2" id="h">
                                                                    <label class="form-check-label" for="h">
                                                                        High to Low
                                                                    </label>
                                                                </div>
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="r2" id="l">
                                                                    <label class="form-check-label" for="l">
                                                                        Low to High
                                                                    </label>
                                                                </div>
                                                            </div>

                                                            <div class="col-12 mt-3">
                                                                <label class="form-lable fw-bold">By Condition</label>
                                                            </div>

                                                            <div class="col-12">
                                                                <hr style="width: 80%;">
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="r3" id="b">
                                                                    <label class="form-check-label" for="b">
                                                                        Brand New
                                                                    </label>
                                                                </div>
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="r3" id="u">
                                                                    <label class="form-check-label" for="u">
                                                                        Used
                                                                    </label>
                                                                </div>
                                                            </div>

                                                            <div class="col-12">
                                                                <hr />
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="row">
                                                                    <div class="col-12 d-grid">
                                                                        <button class="btn btn-outline-warning fs-5 text-black fw-bold" onclick="sort(0);">Sort <i class="bi bi-funnel"></i></button>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <!-- Filter -->
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-lg-9 col-12" id="productDiv">
                                        <div class="row p-2" id="sort">

                                            <div class="col-12 rounded bg-white text-center">
                                                <div class="row justify-content-center p-2">

                                                    <?php

                                                    $pageno;

                                                    if (isset($_GET["page"])) {
                                                        $pageno = $_GET["page"];
                                                    } else {
                                                        $pageno = 1;
                                                    }

                                                    $product_rs = Database::search("SELECT * FROM `product`");
                                                    $product_num = $product_rs->num_rows;

                                                    $results_per_page = 6;
                                                    $number_of_pages = ceil($product_num / $results_per_page);

                                                    $page_results = ($pageno - 1) * $results_per_page;
                                                    $selected_rs = Database::search("SELECT * FROM `product` LIMIT " . $results_per_page . " OFFSET " . $page_results . "");

                                                    $selected_num = $selected_rs->num_rows;

                                                    for ($x = 0; $x < $selected_num; $x++) {
                                                        $selected_data = $selected_rs->fetch_assoc();

                                                    ?>

                                                        <!-- card -->

                                                        <div class="card mb-3 mt-3 col-12 col-lg-6">
                                                            <div class="row">
                                                                <div class="col-md-4 mt-4">
                                                                    <?php

                                                                    $product_img_rs = Database::search("SELECT * FROM `images` WHERE `product_id` = '" . $selected_data["id"] . "'");
                                                                    $product_img_data = $product_img_rs->fetch_assoc();

                                                                    ?>

                                                                    <img src="<?php echo ($product_img_data["code"]); ?>" class="img-fluid rounded-start" style="height: 100px;">
                                                                </div>

                                                                <div class="col-md-8">
                                                                    <div class="card-body text-start">
                                                                        <h5 class="card-title fw-bold"><?php echo ($selected_data["title"]); ?></h5>
                                                                        <span class="card-text fw-bold" style="color: #d18800;">Rs. <?php echo ($selected_data["price"]); ?> .00</span><br />
                                                                        <span class="card-text fw-bold text-dark"><?php echo ($selected_data["qty"]); ?> Items left</span>
                                                                        <div class="form-check form-switch">
                                                                            <input class="form-check-input" type="checkbox" role="switch" id="fd<?php echo ($selected_data["id"]); ?>" <?php if ($selected_data["status_id"] == 2) {
                                                                                                                                                                                        ?> checked <?php
                                                                                                                                                                                                } ?> onclick="changeStatus(<?php echo ($selected_data['id']); ?>);" />
                                                                            <label class="form-check-label fw-bold text-black-50" for="fd<?php echo ($selected_data["id"]); ?>">

                                                                                <?php if ($selected_data["status_id"] == 2) {
                                                                                ?>
                                                                                    Make your product active
                                                                                <?php
                                                                                } else {
                                                                                ?>
                                                                                    Make your product deactive
                                                                                <?php
                                                                                } ?>

                                                                            </label>
                                                                        </div>

                                                                        <div class="row">
                                                                            <div class="col-12">
                                                                                <div class="row g-1">
                                                                                    <div class="col-12 col-lg-6 d-grid">
                                                                                        <button class="btn btn-outline-dark fw-bold" onclick="sendPid(<?php echo ($selected_data['id']); ?>);"><i class="bi bi-arrow-repeat fs-4"></i></button>
                                                                                    </div>
                                                                                    <div class="col-12 col-lg-6 d-grid">
                                                                                        <button class="btn btn-outline-dark fw-bold" onclick="deleteProduct(<?php echo ($selected_data['id']); ?>);"><i class="bi bi-trash3-fill fs-4"></i></button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- card -->

                                                    <?php

                                                    }

                                                    ?>

                                                    <div class="col-12 text-center mb-3">
                                                        <nav aria-label="Page navigation example">
                                                            <ul class="pagination pagination-lg justify-content-center">
                                                                <li class="page-item">
                                                                    <a class="page-link" href="
                                                <?php if ($pageno <= 1) {
                                                    echo ("#");
                                                } else {
                                                    echo "?page=" . ($pageno - 1);
                                                } ?>
                                                " aria-label="Previous">
                                                                        <span aria-hidden="true">&laquo;</span>
                                                                    </a>
                                                                </li>
                                                                <?php

                                                                for ($x = 1; $x <= $number_of_pages; $x++) {
                                                                    if ($x == $pageno) {
                                                                ?>
                                                                        <li class="page-item active">
                                                                            <a class="page-link" href="<?php echo "?page=" . ($x); ?>"><?php echo $x; ?></a>
                                                                        </li>
                                                                    <?php
                                                                    } else {
                                                                    ?>
                                                                        <li class="page-item">
                                                                            <a class="page-link" href="<?php echo "?page=" . ($x); ?>"><?php echo $x; ?></a>
                                                                        </li>
                                                                <?php
                                                                    }
                                                                }

                                                                ?>

                                                                <li class="page-item">
                                                                    <a class="page-link" href="
                                                <?php if ($pageno >= $number_of_pages) {
                                                    echo ("#");
                                                } else {
                                                    echo "?page=" . ($pageno + 1);
                                                } ?>
                                                " aria-label="Next">
                                                                        <span aria-hidden="true">&raquo;</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </nav>
                                                    </div>

                                                </div>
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

                                    $active_users_rs = Database::search("SELECT * FROM `user`");
                                    $active_users_num = $active_users_rs->num_rows;

                                    for ($x = 0; $x < $active_users_num; $x++) {
                                        $active_users_data = $active_users_rs->fetch_assoc();

                                        if ($active_users_data["status"] == 1) {
                                    ?>
                                            <div class="col-12 bg-white rounded border border-1" id="userDiv">
                                                <div class="row">
                                                    <div class="col-lg-6 col-12 mt-2">
                                                        <div class="card mb-3 mx-0 col-12">
                                                            <div class="row g-0">
                                                                <div class="col-12 mt-3 mb-3">
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <?php
                                                                            if (empty($active_users_data["fname"]) && empty($active_users_data["lname"])) {
                                                                            ?>
                                                                                <span class="fw-bold text-white fs-5 badge bg-warning ms-3">User :</span>&nbsp;
                                                                                <span class="fw-bold text-black fs-5">--------</span>&nbsp;
                                                                            <?php
                                                                            } else {
                                                                            ?>
                                                                                <span class="fw-bold text-white fs-5 badge bg-warning ms-3">User :</span>&nbsp;
                                                                                <span class="fw-bold text-black fs-5"><?php echo ($active_users_data["fname"] . " " . $active_users_data["lname"]); ?></span>&nbsp;
                                                                            <?php
                                                                            }
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <hr>

                                                                <div class="col-4">
                                                                    <span class="d-inline-block" tabindex="0" data-bs-toggle="popover" data-bs-trigger="hover focus" data-bs-content="description" title="Product Details">
                                                                        <img src="resource/new_user.png" class="img-fluid rounded-start ms-3" style="max-width: 200px;">
                                                                    </span>
                                                                </div>
                                                                <div class="offset-4 offset-lg-5 col-3">
                                                                    <div class="card-body d-grid">
                                                                        <button class="btn <?php if ($active_users_data["status"] == 2) { ?> btn-outline-danger <?php } else { ?> btn-outline-success <?php } ?>" onclick="activateUser(<?php echo ($active_admin_data['id']); ?>);">
                                                                            <?php if ($active_users_data["status"] == 1) {
                                                                                echo ("Activated");
                                                                            } else {
                                                                                echo ("Deactivated");
                                                                            } ?>
                                                                        </button>
                                                                    </div>
                                                                </div>

                                                                <hr>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                    <?php
                                        }
                                    }

                                    ?>

                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="v-pills-settings-tab" tabindex="0">...</div>

                    </div>
                </div>


            </div>
        </div>

        <script src="script.js"></script>
        <script src="bootstrap.bundle.js"></script>
        <script src="jquery-3.6.0.js"></script>
    </body>

    </html>

<?php

} else {
    echo ("You are not a valid Admin");
}

?>