<?php

session_start();
require "connection.php";

if (isset($_SESSION["au"])) {
    if (isset($_SESSION["p"])) {
?>

        <!DOCTYPE html>

        <html>

        <head>

            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">

            <title>Add Product | BuyCam</title>

            <link rel="stylesheet" href="style.css" />
            <link rel="stylesheet" href="bootstrap.css" />
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />

            <link rel="icon" href="resource/logo.png">

        </head>

        <body>

            <div class="container-fluid">
                <div class="row">

                    <?php require "adminHeader.php"; ?>

                    <div class="col-12" style="background-color: #f4f4f4;">
                        <div class="row">

                            <div class="offset-4 col-4 mt-2 rounded bg-white border border-1">
                                <h2 class="h2 fw-bold text-center text-decoration-underline" style="color: #d18000;">Update Product</h2>
                            </div>

                            <div class="col-12">
                                <div class="row p-5">

                                    <div class="offset-1 col-10 bg-white rounded">
                                        <div class="row p-2">

                                            <div class="col-12 col-lg-4 border-end border-secondary">
                                                <div class="row">

                                                    <div class="col-12">
                                                        <label class="form-lable fw-bold text-black-50" style="font-size: 20px;">Select Category</label>
                                                    </div>

                                                    <div class="col-12">
                                                        <select class="form-select text-center border-0 border-bottom" id="category" disabled>
                                                            <?php
                                                            $product = $_SESSION["p"];

                                                            $category_rs = Database::search("SELECT * FROM `category` WHERE `id`='" . $product["category_id"] . "'");
                                                            $category_data = $category_rs->fetch_assoc();

                                                            ?>
                                                            <option><?php echo ($category_data["name"]) ?></option>
                                                        </select>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-4 border-end border-secondary">
                                                <div class="row">

                                                    <div class="col-12">
                                                        <label class="form-lable fw-bold text-black-50" style="font-size: 20px;">Select Brands</label>
                                                    </div>

                                                    <div class="col-12">
                                                        <select class="form-select text-center border-0 border-bottom" id="brand" disabled>
                                                            <?php

                                                            $brand_rs = Database::search("SELECT * FROM `brand` WHERE `id` IN (SELECT `brand_id` FROM `brand_has_model` WHERE `id`='" . $product["brand_has_model_id"] . "')");
                                                            $brand_data = $brand_rs->fetch_assoc();

                                                            ?>
                                                            <option><?php echo ($brand_data["name"]) ?></option>
                                                        </select>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-4">
                                                <div class="row">

                                                    <div class="col-12">
                                                        <label class="form-lable fw-bold text-black-50" style="font-size: 20px;">Select Model</label>
                                                    </div>

                                                    <div class="col-12">
                                                        <select class="form-select text-center border-0 border-bottom" id="model" disabled>
                                                            <?php

                                                            $model_rs = Database::search("SELECT * FROM `model` WHERE `id` IN (SELECT `model_id` FROM `brand_has_model` WHERE `id`='" . $product["brand_has_model_id"] . "')");
                                                            $model_data = $model_rs->fetch_assoc();

                                                            ?>
                                                            <option><?php echo ($model_data["name"]) ?></option>
                                                        </select>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <hr class="border-warning" style="border-width: 3px;" />
                                            </div>

                                            <div class="col-12 col-lg-6 border-end border-secondary">
                                                <div class="row">

                                                    <div class="col-12">
                                                        <label class="form-lable fw-bold text-black-50" style="font-size: 20px;">
                                                            Add your title
                                                        </label>
                                                    </div>

                                                    <div class="col-12">
                                                        <input type="text" class="form-control border-0 border-bottom" id="title" value="<?php echo $product["title"] ?>" />
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-6">
                                                <div class="row">

                                                    <div class="col-12">
                                                        <label class="form-lable fw-bold text-black-50" style="font-size: 20px;">
                                                            Select Product Condition
                                                        </label>
                                                    </div>

                                                    <?php

                                                    if ($product["condition_id"] == 1) {

                                                    ?>
                                                        <div class="col-12 text-center">
                                                            <div class="form-check form-check-inline mx-5">
                                                                <input class="form-check-input" name="c" type="radio" id="b" checked disabled />
                                                                <label class="form-check-label" for="b">Brand New</label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" name="c" type="radio" id="u" disabled />
                                                                <label class="form-check-label" for="u">Used</label>
                                                            </div>
                                                        </div>
                                                    <?php

                                                    } else {

                                                    ?>
                                                        <div class="col-12 text-center">
                                                            <div class="form-check form-check-inline mx-5">
                                                                <input class="form-check-input" name="c" type="radio" id="b" disabled />
                                                                <label class="form-check-label" for="b">Brand New</label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" name="c" type="radio" id="u" checked disabled />
                                                                <label class="form-check-label" for="u">Used</label>
                                                            </div>
                                                        </div>
                                                    <?php

                                                    }

                                                    ?>

                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <hr class="border-warning" style="border-width: 3px;" />
                                            </div>

                                            <div class="col-12">
                                                <div class="row">

                                                    <div class="col-12 col-lg-6 border-end border-secondary">
                                                        <div class="row">

                                                            <div class="col-12">
                                                                <label class="form-lable fw-bold text-black-50" style="font-size: 20px;">
                                                                    Add Product Quantity
                                                                </label>
                                                            </div>
                                                            <div class="col-12 mt-4">
                                                                <input type="number" class="form-control border-0 border-bottom" min="0" id="qty" value="<?php echo ($product["qty"]); ?>"/>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-lg-6">
                                                        <div class="row">

                                                            <div class="col-12">
                                                                <label class="form-lable fw-bold text-black-50" style="font-size: 20px;">
                                                                    Cost Per Item
                                                                </label>
                                                            </div>
                                                            <div class="offset-0 offset-lg-2 col-12 col-lg-8">
                                                                <div class="input-group mb-2 mt-2">
                                                                    <span class="input-group-text border-0 border-bottom">Rs.</span>
                                                                    <input type="text" class="form-control border-0 border-bottom" id="cost" value="<?php echo ($product["price"]); ?>" disabled />
                                                                    <span class="input-group-text border-0 border-bottom">.00</span>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <hr class="border-warning" style="border-width: 3px;" />
                                            </div>

                                            <div class="col-12">
                                                <div class="row">

                                                    <div class="col-12">
                                                        <label class="form-lable fw-bold text-black-50" style="font-size: 20px;">
                                                            Delivery Cost
                                                        </label>
                                                    </div>
                                                    <div class="col-12 col-lg-6 border-end border-secondary">
                                                        <div class="row">
                                                            <div class="col-12 offset-lg-1 col-lg-3">
                                                                Delivery cost within Colombo
                                                            </div>
                                                            <div class="col-12 col-lg-8">
                                                                <div class="input-group mb-2 mt-2">
                                                                    <span class="input-group-text border-0 border-bottom">Rs.</span>
                                                                    <input type="text" class="form-control border-0 border-bottom" id="dwc" value="<?php echo ($product["delivery_fee_colombo"]); ?>"/>
                                                                    <span class="input-group-text border-0 border-bottom">.00</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-lg-6">
                                                        <div class="row">
                                                            <div class="col-12 offset-lg-1 col-lg-3">
                                                                Delivery cost out of Colombo
                                                            </div>
                                                            <div class="col-12 col-lg-8">
                                                                <div class="input-group mb-2 mt-2">
                                                                    <span class="input-group-text border-0 border-bottom">Rs.</span>
                                                                    <input type="text" class="form-control border-0 border-bottom" id="doc" value="<?php echo ($product["delivery_fee_other"]); ?>"/>
                                                                    <span class="input-group-text border-0 border-bottom">.00</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <hr class="border-warning" style="border-width: 3px;" />
                                            </div>

                                            <div class="col-12">
                                                <div class="row">

                                                    <div class="col-12">
                                                        <div class="col-12">
                                                            <label class="form-lable fw-bold text-black-50" style="font-size: 20px;">
                                                                Approved Payment Methods
                                                            </label>
                                                        </div>
                                                        <div class="col-12 text-center">
                                                            <div class="row">
                                                                <div class="offset-lg-1 col-lg-2 col-3 pm pm1"></div>
                                                                <div class="col-2 col-3 pm pm2"></div>
                                                                <div class="col-2 col-3 pm pm3"></div>
                                                                <div class="col-2 col-3 pm pm4"></div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <hr class="border-warning" style="border-width: 3px;" />
                                            </div>

                                            <div class="col-12">
                                                <div class="row">

                                                    <div class="col-12">
                                                        <label class="form-lable fw-bold text-black-50" style="font-size: 20px;">
                                                            Key Features
                                                        </label>
                                                    </div>
                                                    <div class="col-6 mt-3">
                                                        <input type="text" class="form-control border-0 border-bottom" id="kf1" value="<?php echo ($product["kf_1"]); ?>"/>
                                                    </div>
                                                    <div class="col-6 mt-3">
                                                        <input type="text" class="form-control border-0 border-bottom" id="kf2" value="<?php echo ($product["kf_2"]); ?>"/>
                                                    </div>
                                                    <div class="col-6 mt-3">
                                                        <input type="text" class="form-control border-0 border-bottom" id="kf3" value="<?php echo ($product["kf_3"]); ?>"/>
                                                    </div>
                                                    <div class="col-6 mt-3">
                                                        <input type="text" class="form-control border-0 border-bottom" id="kf4" value="<?php echo ($product["kf_4"]); ?>"/>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <hr class="border-warning" style="border-width: 3px;" />
                                            </div>

                                            <div class="col-12">
                                                <div class="row">

                                                    <div class="col-12">
                                                        <label class="form-lable fw-bold text-black-50" style="font-size: 20px;">
                                                            Product Description
                                                        </label>
                                                    </div>
                                                    <div class="col-12">
                                                        <textarea cols="30" rows="15" class="form-control" id="desc"><?php echo ($product["description"]); ?></textarea>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <hr class="border-warning" style="border-width: 3px;" />
                                            </div>

                                            <div class="col-12">
                                                <div class="row">

                                                    <div class="col-12">
                                                        <label class="form-lable fw-bold text-black-50" style="font-size: 20px;">
                                                            Add Product Images
                                                        </label>
                                                    </div>
                                                    <div class="offset-lg-2 col-lg-8 col-12 mt-2">
                                                        <div class="input-group mb-3">
                                                            <input type="file" class="form-control border-0 border-bottom" id="filechoose" accept=".jpg,.jpeg,.png" multiple />
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <hr class="border-warning" style="border-width: 3px;" />
                                            </div>

                                            <div class="col-12">
                                                <div class="row">

                                                    <div class="offset-lg-4 col-12 col-lg-4 d-grid mt-3 mb-3">
                                                        <button class="btn btn-outline-warning text-dark fw-bold fs-5" onclick="updateProduct();"><i class="bi bi-plus-square-fill fs-5"></i> Update Product</button>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>

                    <?php include "footer.php" ?>

                </div>
            </div>


            <script src="bootstrap.bundle.js"></script>
            <script src="script.js"></script>
        </body>

        </html>

<?php
    } else {
        echo ("Invalid Product");
    }
} else {
    echo ("You are not a valid Admin !");
}

?>