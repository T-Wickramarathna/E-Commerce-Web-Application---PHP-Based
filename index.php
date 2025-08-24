<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />

    <link rel="icon" href="resource/logo.png">

    <title>Home | BuyCam</title>

</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <?php include "header.php"; ?>

            <!-- Carousel -->
            <div class="col-12">
                <div class="row">

                    <div id="carouselExampleAutoplaying" class="carousel slide m-0 p-0 d-lg-block d-none" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="resource/carousel_1.jpg" class="d-block w-100 carousel-img" />
                            </div>
                            <div class="carousel-item">
                                <img src="resource/carousel_2.jpg" class="d-block w-100 carousel-img" />
                            </div>
                            <div class="carousel-item">
                                <img src="resource/carousel_3.jpg" class="d-block w-100 carousel-img" />
                            </div>
                            <div class="carousel-item">
                                <img src="resource/carousel_4.jpg" class="d-block w-100 carousel-img" />
                            </div>
                            <div class="carousel-item">
                                <img src="resource/carousel_5.jpg" class="d-block w-100 carousel-img" />
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>

                </div>
            </div>
            <!-- Carousel -->

            <div class="col-12">
                <div class="row p-3">

                    <div class="col-12" style="border-radius: 8px; background-color: rgba(190, 188, 188, 0.397); box-shadow: #b4b4b2 0px 0px 10px 10px;">
                        <div class="row justify-content-center align-items-center p-3">
                            <div class="col-12 bg-white" style="border-radius: 8px;">
                                <div class="row p-2">

                                    <div class="col-lg-4 col-6 mt-2" style="cursor: pointer;" onclick="window.location='photography.php'">
                                        <div class="row justify-content-center text-center">
                                            <img class="item-img" src="resource/home_dslr.jpg" style="width: 210px;" id="home_dslr" />
                                            <label for="home_dslr" class="fs-3 item-caption">DSLR Cameras</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-6 mt-2" style="cursor: pointer;" onclick="window.location='videography.php'">
                                        <div class="row justify-content-center text-center">
                                            <img class="item-img" src="resource/home_videography.jpg" style="width: 210px;" id="home_dslr" />
                                            <label for="home_dslr" class="fs-3 item-caption">Video Cameras</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-6 mt-2" style="cursor: pointer;" onclick="window.location='lenses.php'">
                                        <div class="row justify-content-center text-center">
                                            <img class="item-img" src="resource/home_lens.jpg" style="width: 210px;" id="home_dslr" />
                                            <label for="home_dslr" class="fs-3 item-caption">Lenses</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-6 mt-2" style="cursor: pointer;" onclick="window.location='drones.php'">
                                        <div class="row justify-content-center text-center">
                                            <img class="item-img" src="resource/home_drone.jpg" style="width: 210px;" id="home_dslr" />
                                            <label for="home_dslr" class="fs-3 item-caption">Drones</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-6 mt-2" style="cursor: pointer;" onclick="window.location='lighting.php'">
                                        <div class="row justify-content-center text-center">
                                            <img class="item-img" src="resource/home_lighting.jpg" style="width: 210px;" id="home_dslr" />
                                            <label for="home_dslr" class="fs-3 item-caption">Lighting</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-6 mt-2" style="cursor: pointer;" onclick="window.location='optics.php'">
                                        <div class="row justify-content-center text-center">
                                            <img class="item-img" src="resource/home_optical.jpg" style="width: 210px;" id="home_dslr" />
                                            <label for="home_dslr" class="fs-3 item-caption">Opticals</label>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-12" style="background-color: #f4f4f4;">
                <div class="row p-2">

                    <div class="col-12 mb-4">
                        <div class="row" id="searchResult">

                            <div class="col-12">
                                <img src="resource/aperture.png" style="width: 35px;" class="mt-2 ms-3" />
                                <span class="fs-2 fw-bold ms-3 mt-2 text-warning">New Arrivals</span>
                            </div>

                            <div class="col-12 p-2">
                                <div class="col-12 bg-white mt-3" style="border-radius: 8px;">
                                    <div class="row gap-2 pt-3 pb-3 justify-content-evenly">

                                        <?php

                                        require "connection.php";
                                        $product_rs = Database::search("SELECT * FROM `product` ORDER BY `datetime_added` DESC LIMIT 4");
                                        $product_num = $product_rs->num_rows;

                                        for ($x = 0; $x < $product_num; $x++) {
                                            $product_data = $product_rs->fetch_assoc();
                                        ?>

                                            <div class="card border-0 home-card" style="width: 20rem;">

                                            <?php

                                            $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $product_data["id"] . "'");
                                            $image_data = $image_rs->fetch_assoc();

                                            ?>
                                                <a href="<?php echo ("singleProductView.php?id=" . $product_data["id"]); ?>">
                                                    <img src="<?php echo ($image_data["code"]); ?>" class="card-img-top img-thumbnail border-0 home-categoryView mt-2" style="height: 200px; background-size: contain;" />
                                                </a>
                                                <div class="card-body p-0 pb-2" style="width: 18rem;">
                                                    <h5 class="card-title text-black-50"><?php echo ($product_data["title"]); ?></h5>
                                                    <p class="card-text">

                                                        <?php

                                                        $price = $product_data["price"];
                                                        $adding_price = ($price / 100) * 5;
                                                        $new_price = $price + $adding_price;
                                                        $difference = $new_price - $price;
                                                        $percentage = ($difference / $price) * 100;

                                                        ?>

                                                        <span class="fs-3 fw-bold text-dark">Rs. <?php echo ($product_data["price"]); ?>.00</span><br />
                                                        <span class="fs-6 text-black-50 text-decoration-line-through">Rs. <?php echo ($new_price); ?>.00 </span> &nbsp;
                                                        <span style="color: #e80000;">You save <span class="fs-5 fw-bold" style="color: #e80000;"> Rs. <?php echo ($difference); ?> .00 (<?php echo ($percentage); ?>%)</span></span> <br />
                                                        <span>
                                                            <i class="bi bi-star-fill fs-5" style="color: #d18800;"></i>
                                                            <i class="bi bi-star-fill fs-5" style="color: #d18800;"></i>
                                                            <i class="bi bi-star-fill fs-5" style="color: #d18800;"></i>
                                                            <i class="bi bi-star-fill fs-5" style="color: #d18800;"></i>
                                                            <i class="bi bi-star-half fs-5" style="color: #d18800;"></i>
                                                        </span>
                                                    </p>
                                                </div>
                                            </div>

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

            <?php include "footer.php"; ?>

        </div>
    </div>


    <script src="script.js"></script>
    <script src="bootstrap.bundle.js"></script>
    <script src="jquery-3.6.0.js"></script>
</body>

</html>