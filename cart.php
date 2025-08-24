<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />

    <link rel="icon" href="resource/logo.png">

    <title>Cart | BuyCam</title>

</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <?php include "header.php";

            require "connection.php";

            if (isset($_SESSION["u"])) {

                $email = $_SESSION["u"]["email"];

                $total = 0;
                $subtotal = 0;
                $shipping = 0;

            ?>

                <div class="col-12" style="background-color: #f2f2f2;">
                    <div class="row">

                        <div class="col-12 mt-2">
                            <div class="row ps-3">
                                <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none"><i class="bi bi-house-fill"></i></a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Cart</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>

                        <?php

                        $cart_rs = Database::search("SELECT * FROM `cart` WHERE `user_email` = '" . $email . "'");
                        $cart_num = $cart_rs->num_rows;

                        if ($cart_num == 0) {

                        ?>

                            <!-- Empty -->
                            <div class="col-12 mt-2 mb-4">
                                <div class="row">

                                    <div class="offset-3 col-6 mt-5">
                                        <div class="row d-flex justify-content-center align-items-center text-center">
                                            <img src="resource/cart.png" style="height: 150px; width:150px;" />
                                            <h3 class="text-black-50 fw-bold">Your Cart is Empty !</h3>
                                            <div class="col-5">
                                                <div class="row d-grid">
                                                    <button class="btn btn-outline-warning text-dark fw-bold" onclick="window.location='index.php';">Continue Shopping</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <!-- Empty -->
                        <?php

                        } else {

                        ?>
                            <!-- Cart View -->
                            <div class="col-12 mt-2 mb-2">
                                <div class="row">

                                    <div class="col-12 ms-3">
                                        <h3 class="fw-bold text-black-50">Your Cart <i class="bi bi-cart2 fs-2"></i> (<?php echo ($cart_num); ?> items)</h3>
                                    </div>

                                    <div class="col-12 ps-2 pe-2">
                                        <hr />
                                    </div>

                                    <div class="col-8">
                                        <div class="row p-2">
                                            <div class="col-12 bg-white rounded">
                                                <div class="row p-1">

                                                    <?php

                                                    for ($x = 0; $x < $cart_num; $x++) {
                                                        $cart_data = $cart_rs->fetch_assoc();

                                                        $product_rs = Database::search("SELECT * FROM `product` WHERE `id` = '" . $cart_data["product_id"] . "'");
                                                        $product_data = $product_rs->fetch_assoc();

                                                        $total = $total + ($product_data["price"] * $cart_data["qty"]);

                                                        $address_rs = Database::search("SELECT district.id AS did from `user_has_address` INNER JOIN `city` ON user_has_address.city_id=city.id INNER JOIN 
                                                        `district` ON city.district_id=district.id WHERE `user_email`='" . $email . "'");

                                                        $address_data = $address_rs->fetch_assoc();

                                                        $ship = 0;

                                                        if ($address_data["did"] == 5) {
                                                            $ship = $product_data["delivery_fee_colombo"];
                                                            $shipping = $shipping + $ship;
                                                        } else {
                                                            $ship = $product_data["delivery_fee_other"];
                                                            $shipping = $shipping + $ship;
                                                        }

                                                    ?>

                                                        <div class="col-12 border border-1 rounded" id="cartDiv">
                                                            <div class="row">

                                                                <div class="col-12 border-bottom border-1" style="background-color: #e0e0e0;">
                                                                    <span class="fs-5 fw-bold">Product</span>
                                                                </div>

                                                                <?php

                                                                $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $product_data["id"] . "'");
                                                                $image_data = $image_rs->fetch_assoc();

                                                                ?>

                                                                <div class="col-2 p-2">
                                                                    <div class="row">
                                                                        <a href="">
                                                                            <img src="<?php echo ($image_data["code"]); ?>" style="height: 100px;" />
                                                                        </a>
                                                                    </div>
                                                                </div>

                                                                <div class="col-3">
                                                                    <div class="row">
                                                                        <span class="fs-6 fw-bold mt-3 text-black-50"><?php echo $product_data["title"]; ?></span>
                                                                    </div>
                                                                </div>

                                                                <div class="col-3">
                                                                    <div class="row">
                                                                        <span class="fs-6 fw-bold mt-3 text-black-50">Rs. <?php echo $product_data["price"]; ?>.00</span>
                                                                    </div>
                                                                </div>

                                                                <div class="col-1">
                                                                    <div class="row">
                                                                        <div class="col-4 mt-3 justify-content-center d-flex flex-column align-items-center" style="height: 15px;" onclick='qty_increase(<?php echo ($product_data["qty"]); ?>);'>
                                                                            <i class="bi bi-plus-circle" style="cursor: pointer;"></i>
                                                                        </div>
                                                                        <div class="col-4 mt-3 justify-content-center d-flex flex-column align-items-center bg-white border border-1" style="height: 15px;">
                                                                            <span class="fw-bold" id="qty_input"><?php echo ($cart_data["qty"]); ?></span>
                                                                        </div>
                                                                        <div class="col-4 mt-3 justify-content-center d-flex flex-column align-items-center" style="height: 15px;" onclick="qty_decrease();">
                                                                            <i class="bi bi-dash-circle" style="cursor: pointer;"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="col-3">
                                                                    <div class="row text-end">
                                                                        <span class="mt-3 fw-bold text-black-50">Sub Total :</span><br />
                                                                        <span class="fw-bold">Rs. <?php echo ($product_data["price"] * $cart_data["qty"]) + $ship; ?>.00</span>
                                                                    </div>
                                                                </div>

                                                                <div class="col-12 mb-2">
                                                                    <div class="row">
                                                                        <hr />
                                                                        <div class="offset-5 col-1 d-grid">
                                                                            <button class="btn" onclick="deleteFromCart(<?php echo $cart_data['id']; ?>);"><i class="bi bi-trash3-fill"></i></button>
                                                                        </div>
                                                                        <div class="col-2 d-grid">
                                                                            <button class="btn btn-outline-warning text-dark fw-bold" onclick="addToCart(<?php echo ($product_data['id']); ?>);">Update Cart</button>
                                                                        </div>
                                                                        <div class="col-2 d-grid">
                                                                            <button class="btn btn-outline-success text-dark fw-bold" onclick="payNow(<?php echo ($product_data['id']); ?>);">Buy Now</button>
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

                                    <div class="col-4">
                                        <div class="row p-2">
                                            <div class="col-12 bg-white rounded">
                                                <div class="row p-1">

                                                    <div class="col-12">
                                                        <div class="row">
                                                            <span class="fs-5 fw-bold text-dark">
                                                                Price Details
                                                            </span>
                                                            <hr class="mt-2" />
                                                        </div>
                                                    </div>

                                                    <div class="col-6">
                                                        <div class="row">
                                                            <span class="fw-bold fs-5 text-black-50">Items (<?php echo ($cart_num); ?>) :</span>
                                                        </div>
                                                    </div>

                                                    <div class="col-6">
                                                        <div class="row text-end">
                                                            <span class="fw-bold fs-5 text-black-50">Rs. <?php echo $total; ?>.00</span>
                                                        </div>
                                                    </div>

                                                    <div class="col-6 mt-2">
                                                        <div class="row">
                                                            <span class="fw-bold fs-5 text-black-50">Delivery Fee :</span>
                                                        </div>
                                                    </div>

                                                    <div class="col-6 mt-2">
                                                        <div class="row text-end">
                                                            <span class="fw-bold fs-5 text-black-50">Rs. <?php echo $shipping; ?>.00</span>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-3">
                                                        <div class="row">
                                                            <hr />
                                                        </div>
                                                    </div>

                                                    <div class="col-5 mb-2">
                                                        <div class="row">
                                                            <span class="fw-bold fs-5 text-black">Total</span>
                                                        </div>
                                                    </div>

                                                    <div class="col-7 mb-2">
                                                        <div class="row text-end">
                                                            <span class="fw-bold fs-5 text-black-50">Rs. <?php echo ($total + $shipping); ?>.00</span>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-12 mt-2">
                                                <div class="row d-grid">
                                                    <button class="btn btn-outline-success fs-5 fw-bold text-dark">Checkout Order</button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                            <!-- Cart View -->
                        <?php

                        }

                        ?>

                    </div>
                </div>

                <?php include "footer.php"; ?>

        </div>
    </div>


    <script src="script.js"></script>
    <script src="bootstrap.bundle.js"></script>
    <script src="jquery-3.6.0.js"></script>
    <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>

</body>

</html>

<?php
            }

?>