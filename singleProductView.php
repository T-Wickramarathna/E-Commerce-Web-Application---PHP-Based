<?php include "header.php";

require "connection.php";

if (isset($_GET["id"])) {

    $pid = $_GET["id"];

    $product_rs = Database::search("SELECT product.id,product.price,product.qty,product.description,product.kf_1,product.kf_2,
  product.kf_3,product.kf_4,product.title,product.datetime_added,product.delivery_fee_colombo,product.delivery_fee_other,product.category_id,
  product.brand_has_model_id,product.status_id,product.condition_id,model.name AS mname,
  brand.name AS bname FROM `product` INNER JOIN brand_has_model ON 
  brand_has_model.id=product.brand_has_model_id INNER JOIN `brand` ON brand.id=brand_has_model.brand_id
  INNER JOIN `model` ON model.id=brand_has_model.model_id WHERE product.id='" . $pid . "'");

    $product_num = $product_rs->num_rows;

    if ($product_num == 1) {

        $product_data = $product_rs->fetch_assoc();

?>

        <!DOCTYPE html>
        <html>

        <head>

            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">

            <link rel="stylesheet" href="style.css" />
            <link rel="stylesheet" href="bootstrap.css">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />

            <link rel="icon" href="resource/logo.png">

            <title>Single Product View | BuyCam</title>

        </head>

        <body onload="loadMainImg(0)">

            <div class="container-fluid">
                <div class="row">

                    <?php

                    if (isset($_SESSION["u"])) {

                    ?>

                        <div class="col-12 mt-3 bg-white">
                            <div class="row p-2">

                                <div class="col-12 mt-3 ms-2">
                                    <div class="row">
                                        <h2 class="text-dark fw-bold"><?php echo ($product_data["title"]); ?></h2>
                                        <span>
                                            <i class="bi bi-star-fill fs-5" style="color: #d18800;"></i>
                                            <i class="bi bi-star-fill fs-5" style="color: #d18800;"></i>
                                            <i class="bi bi-star-fill fs-5" style="color: #d18800;"></i>
                                            <i class="bi bi-star-fill fs-5" style="color: #d18800;"></i>
                                            <i class="bi bi-star-half fs-5" style="color: #d18800;"></i>
                                        </span>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-12">
                            <div class="row">

                                <div class="col-6">
                                    <div class="row">

                                        <div class="col-12">
                                            <div class="row p-3">
                                                <div class="col-12 align-items-center border border-1" style="border-color: #f0f0f0;">
                                                    <div class="main-img text-center"
                                                        id="main_img"
                                                        style="width:100%; height:400px; background-color:#f8f8f8; background-size:contain; background-repeat:no-repeat; background-position:center;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="row ps-2 pe-2">
                                                <ul class="list-unstyled list-inline text-center gap-2">

                                                    <?php
                                                    $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $pid . "'");
                                                    $image_num = $image_rs->num_rows;
                                                    $img = array();

                                                    if ($image_num != 0) {
                                                        for ($x = 0; $x < $image_num; $x++) {
                                                            $image_data = $image_rs->fetch_assoc();
                                                            $img[$x] = $image_data["code"];
                                                    ?>
                                                            <li class="list-inline-item border border-1" style="border-color: #f0f0f0;">
                                                                <img src="<?php echo $img[$x]; ?>"
                                                                    class="img-thumbnail mt-1 mb-1"
                                                                    id="productImg<?php echo $x; ?>"
                                                                    onclick="loadMainImg(<?php echo $x; ?>)"
                                                                    style="height: 120px; cursor:pointer;" />
                                                            </li>
                                                        <?php
                                                        }
                                                    } else {
                                                        for ($y = 0; $y < 4; $y++) {
                                                        ?>
                                                            <li class="list-inline-item border border-1" style="border-color: #f0f0f0;">
                                                                <img src="resource/empty.svg" class="img-thumbnail mt-1 mb-1" style="height: 120px;" />
                                                            </li>
                                                    <?php
                                                        }
                                                    }
                                                    ?>

                                                </ul>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="row me-2">

                                        <div class="col-12">
                                            <div class="row">

                                                <div class="col-2 mt-3 text-center" style="border-radius: 8px; background-color: #d9f5e7;">
                                                    <h5 class="text-success fw-bold">In Stock</h5>
                                                </div>

                                                <?php


                                                $watchlist_rs = Database::search("SELECT * FROM `watchlist` WHERE `product_id` = '" . $product_data["id"] . "' AND `user_email` = '" . $_SESSION["u"]["email"] . "'");
                                                $watchlist_num = $watchlist_rs->num_rows;

                                                if ($watchlist_num == 1) {

                                                ?>

                                                    <div class="offset-8 mt-2 col-2 text-end">
                                                        <button class="btn" style="background-color: #e0e0e0; border-radius: 100%;" onclick='addToWatchlist(<?php echo $product_data["id"]; ?>);'>
                                                            <i class="bi bi-heart-fill" id="heart<?php echo $product_data["id"]; ?>"></i>
                                                        </button>
                                                    </div>

                                                <?php
                                                } else {
                                                ?>

                                                    <div class="offset-8 mt-2 col-2 text-end">
                                                        <button class="btn" style="background-color: #e0e0e0; border-radius: 100%;" onclick='addToWatchlist(<?php echo $product_data["id"]; ?>);'>
                                                            <i class="bi bi-heart" id="heart<?php echo $product_data["id"]; ?>"></i>
                                                        </button>
                                                    </div>

                                                <?php
                                                }


                                                ?>

                                            </div>
                                        </div>

                                        <div class="col-12 mt-5">
                                            <div class="row">

                                                <?php

                                                $price = $product_data["price"];
                                                $adding_price = ($price / 100) * 5;
                                                $new_price = $price + $adding_price;
                                                $difference = $new_price - $price;
                                                $percentage = ($difference / $price) * 100;

                                                ?>

                                                <div class="col-5">
                                                    <h1 class="text-dark fw-bold">Rs. <?php echo ($price); ?>.00</h1>
                                                </div>
                                                <div class="ms-3 col-6">
                                                    <span class="text-black-50 fw-bold fs-5 text-decoration-line-through">Rs. <?php echo ($new_price); ?>.00</span><br />
                                                    <span class="fw-bold fs-5" style="color: #d18800;">You save Rs. <?php echo ($difference); ?> .00 (<?php echo ($percentage); ?>%)</span>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-12 mt-4" style="background-color: #f4f4f4;">
                                            <div class="row p-3">

                                                <div class="col-3" style="height: 45px;">
                                                    <div class="row">
                                                        <div class="col-4 justify-content-center d-flex flex-column align-items-center" style="border-radius: 4px 0px 0px 4px; height: 45px; background-color: #d8d8d8; cursor: pointer;" onclick='qty_increase(<?php echo ($product_data["qty"]); ?>);'>
                                                            <i class="bi bi-plus-circle fs-4 fw-bold"></i>
                                                        </div>
                                                        <div class="col-4 justify-content-center d-flex flex-column align-items-center bg-white" style="height: 45px;">
                                                            <span class="fs-4 fw-bold" id="qty_input">1</span>
                                                        </div>
                                                        <div class="col-4 justify-content-center d-flex flex-column align-items-center" style="border-radius: 0px 4px 4px 0px; height: 45px; background-color: #d8d8d8; cursor: pointer;" onclick="qty_decrease();">
                                                            <i class="bi bi-dash-circle fs-4 fw-bold"></i>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-3 ms-4 d-grid" style="height: 45px;">
                                                    <button class="btn btn-success" onclick="addToCart(<?php echo ($product_data['id']); ?>);">Add to Cart</button>
                                                </div>

                                                <div class="row mt-3">
                                                    <h5 class="fw-bold" style="color: #d18800;">Very attractive discounts can be availed by using VISA or MASTER</h5>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-6 mt-2 ms-2">
                                    <div class="row">

                                        <div class="col-12">
                                            <h4 class="fw-bold text-black-50">Key Features</h4>
                                        </div>

                                        <div class="col-12">
                                            <div class="row">

                                                <div class="col-6 <?php if (empty($product_data["kf_1"])) {
                                                                        echo ("d-none");
                                                                    } else {
                                                                        echo ("d-block");
                                                                    } ?>">
                                                    <span><i class="bi bi-camera2 text-warning fs-5"></i> <?php echo ($product_data["kf_1"]); ?></span>
                                                </div>
                                                <div class="col-6 <?php if (empty($product_data["kf_2"])) {
                                                                        echo ("d-none");
                                                                    } else {
                                                                        echo ("d-block");
                                                                    } ?>">
                                                    <span><i class="bi bi-camera2 text-warning fs-5"></i> <?php echo ($product_data["kf_2"]); ?></span>
                                                </div>
                                                <div class="col-6 <?php if (empty($product_data["kf_3"])) {
                                                                        echo ("d-none");
                                                                    } else {
                                                                        echo ("d-block");
                                                                    } ?>">
                                                    <span><i class="bi bi-camera2 text-warning fs-5"></i> <?php echo ($product_data["kf_3"]); ?></span>
                                                </div>
                                                <div class="col-6 <?php if (empty($product_data["kf_4"])) {
                                                                        echo ("d-none");
                                                                    } else {
                                                                        echo ("d-block");
                                                                    } ?>">
                                                    <span><i class="bi bi-camera2 text-warning fs-5"></i> <?php echo ($product_data["kf_4"]); ?></span>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-12 mt-3 ms-2 me-2">
                                    <div class="row">

                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active fs-4 fw-bold" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Specs</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link fs-4 fw-bold" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">Reviews</button>
                                            </li>
                                        </ul>

                                        <div class="tab-content" id="myTabContent">
                                            <div class="tab-pane fade show active mt-2" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                                                <p><?php echo ($product_data["description"]); ?></p>
                                            </div>

                                            <div class="tab-pane fade mt-2" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">

                                                <div class="col-12 p-1" style="background-color: #e0e0e0;">
                                                    <div class="row mt-1">
                                                        <span class="fs-5 fw-bold">Theekshana Wickramarathna</span>
                                                    </div>
                                                    <div class="row mt-1">
                                                        <p>Good Product Good Product Good Product Good Product Good Product</p>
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
            <script src="jquery-3.6.0.js"></script>
        </body>

        </html>

<?php

    } else {
        echo ("Sorry about the Inconvenience");
    }
} else {
    echo ("Something went wrong. Please try again later");
}

?>