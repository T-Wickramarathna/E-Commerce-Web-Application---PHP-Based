<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />

    <link rel="icon" href="resource/logo.png">

    <title>Videography | BuyCam</title>

</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <?php include "header.php";

            require "connection.php";

            if (isset($_SESSION["u"])) {

            ?>

                <!-- Carousel -->
                <div class="col-12">
                    <div class="row">

                        <div id="carouselExampleAutoplaying" class="carousel slide m-0 p-0 d-lg-block d-none" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="resource/videography.jpg" class="d-block w-100 carousel-img" />
                                    <div class="carousel-caption d-none d-md-block poster-caption text-start">
                                        <h5 class="poster-title text-white">Videography</h5>
                                        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                            <ol class="breadcrumb">
                                                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none"><i class="bi bi-house-fill"></i></a></li>
                                                <li class="breadcrumb-item active" aria-current="page">Videography</li>
                                            </ol>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- Carousel -->

                <div class="col-12 mt-2 mb-2" style="background-color: #f4f4f4">
                    <div class="row">

                        <?php

                        $videography_rs = Database::search("SELECT * FROM `product` WHERE `category_id`= 2");
                        $videography_num = $videography_rs->num_rows;

                        ?>

                        <div class="col-12 mt-2 mb-2">
                            <h2>Video Cameras > <?php echo ($videography_num); ?> items </h2>
                        </div>

                        <div class="col-12 mb-3">
                            <div class="row bg-white pt-2 pb-2">

                                <div class="col-lg-3 col-12 border-end border-1" id="videographyFilter">
                                    <div class="row">

                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-6 mt-2">
                                                    <span class="fs-5 fw-bold ms-3">Filters</span>
                                                </div>
                                                <div class="col-6 mt-2 text-end">
                                                    <span class="text-danger fs-5 fw-bold me-3" style="cursor: pointer;" onclick="clearSort3();">Clear</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 p-2">
                                            <hr class="border-1" />
                                        </div>

                                        <div class="col-12">
                                            <div class="row">

                                                <span class="fs-5 fw-bold">Brand</span>

                                                <div class="col-12 mt-2 ms-4">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                                        <label class="form-check-label text-black-50" for="flexCheckDefault">
                                                            Canon
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col-12 mt-2 ms-4">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                                        <label class="form-check-label text-black-50" for="flexCheckDefault">
                                                            Nicon
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col-12 mt-2 ms-4">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                                        <label class="form-check-label text-black-50" for="flexCheckDefault">
                                                            Sony
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col-12 p-2">
                                                    <hr class="border-2 text-black-50" />
                                                </div>

                                                <span class="fs-5 fw-bold">Availability</span>

                                                <div class="col-12 mt-2 ms-4">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                                        <label class="form-check-label text-black-50" for="flexCheckDefault">
                                                            In Stock
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col-12 p-2">
                                                    <hr class="border-2 text-black-50" />
                                                </div>

                                                <span class="fs-5 fw-bold">By Condition</span>

                                                <div class="col-12 mt-2 ms-4">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                                        <label class="form-check-label text-black-50" for="flexCheckDefault">
                                                            Brand New
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col-12 mt-2 ms-4">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                                        <label class="form-check-label text-black-50" for="flexCheckDefault">
                                                            Used
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col-12 p-2">
                                                    <hr class="border-2 text-black-50" />
                                                </div>

                                                <span class="fs-5 fw-bold">By Quantity</span>

                                                <div class="col-12 mt-2 ms-4">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                                        <label class="form-check-label text-black-50" for="flexCheckDefault">
                                                            Hign to low
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col-12 mt-2 ms-4">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                                        <label class="form-check-label text-black-50" for="flexCheckDefault">
                                                            Low to high
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col-12 p-2">
                                                    <hr class="border-2 text-black-50" />
                                                </div>

                                                <div class="col-12 p-3 d-grid">
                                                    <button class="btn btn-outline-warning fs-5 text-black fw-bold"> Sort <i class="bi bi-funnel"></i></button>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-lg-9 col-12">
                                    <div class="row">

                                        <div class="col-lg-12 col-12">
                                            <div class="row ps-3 pe-3">

                                                <div class="col-12" style="background-color: #f4f4f4;">
                                                    <div class="row p-2">

                                                        <div class="col-lg-7 col-12">
                                                            <div class="row">
                                                                <div class="col-lg-2 col-5">
                                                                    <span class="fs-5">Sort By :</span>
                                                                </div>
                                                                <div class="col-lg-5 col-7">
                                                                    <select class="form-select" aria-label="Default select example">
                                                                        <option selected>Open this select menu</option>
                                                                        <option value="1">Price high to low</option>
                                                                        <option value="2">Price low to high</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>

                                                <div class="col-12 mt-3">
                                                    <div class="row gap-2">

                                                        <?php

                                                        for ($x = 0; $x < $videography_num; $x++) {
                                                            $videography_data = $videography_rs->fetch_assoc();
                                                        ?>
                                                            <div class="card mb-3 border-0 card-item">
                                                                <div class="row g-0 p-3">
                                                                    <div class="col-lg-3 col-12">

                                                                        <?php

                                                                        $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $videography_data["id"] . "'");
                                                                        $image_data = $image_rs->fetch_assoc();

                                                                        ?>

                                                                        <a href="<?php echo ("singleProductView.php?id=" . $videography_data["id"]); ?>">
                                                                            <img src="<?php echo ($image_data["code"]); ?>" class="img-fluid rounded-start" style="height: 200px;" />
                                                                        </a>
                                                                    </div>
                                                                    <div class="col-lg-9 col-12">
                                                                        <div class="row">
                                                                            <div class="col-lg-8 col-12">
                                                                                <div class="row">
                                                                                    <h4 class="card-title fw-bold text-dark"><?php echo ($videography_data["title"]); ?></h4>
                                                                                    <span class="mt-3 fs-6 fw-bold text-black-50">Key Features</span>
                                                                                    <ul>
                                                                                        <li class="text-black-50 <?php if (empty($videography_data["kf_1"])) {
                                                                                                                        echo ("d-none");
                                                                                                                    } else {
                                                                                                                        echo ("d-block");
                                                                                                                    } ?>"><?php echo ($videography_data["kf_1"]); ?></li>
                                                                                        <li class="text-black-50 <?php if (empty($videography_data["kf_2"])) {
                                                                                                                        echo ("d-none");
                                                                                                                    } else {
                                                                                                                        echo ("d-block");
                                                                                                                    } ?>"><?php echo ($videography_data["kf_2"]); ?></li>
                                                                                        <li class="text-black-50 <?php if (empty($videography_data["kf_3"])) {
                                                                                                                        echo ("d-none");
                                                                                                                    } else {
                                                                                                                        echo ("d-block");
                                                                                                                    } ?>"><?php echo ($videography_data["kf_3"]); ?></li>
                                                                                        <li class="text-black-50 <?php if (empty($videography_data["kf_4"])) {
                                                                                                                        echo ("d-none");
                                                                                                                    } else {
                                                                                                                        echo ("d-block");
                                                                                                                    } ?>"><?php echo ($videography_data["kf_4"]); ?></li>
                                                                                    </ul>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-lg-4 col-12">
                                                                                <div class="row text-start">

                                                                                    <?php

                                                                                    $price = $videography_data["price"];
                                                                                    $adding_price = ($price / 100) * 5;
                                                                                    $new_price = $price + $adding_price;
                                                                                    $difference = $new_price - $price;
                                                                                    $percentage = ($difference / $price) * 100;

                                                                                    ?>

                                                                                    <span class="fs-4 fw-bold text-dark">Rs. <?php echo ($videography_data["price"]); ?>.00</span>
                                                                                    <span class="fs-6 text-black-50 text-decoration-line-through">Rs. <?php echo ($new_price); ?>.00</span>
                                                                                    <span class="text-info">You save <span class="fs-5 fw-bold text-info"> Rs. <?php echo ($difference); ?>.00 (<?php echo ($percentage); ?>%)</span></span> <br />
                                                                                    <div class="col-12 mt-2 d-grid">
                                                                                        <button class="btn btn-outline-success" onclick="addToCart(<?php echo ($videography_data['id']); ?>);">Add To Cart</button>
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

                                            </div>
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

<?php
            }

?>