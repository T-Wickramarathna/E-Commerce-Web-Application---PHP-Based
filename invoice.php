<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />

    <link rel="icon" href="resource/logo.png">

    <title>Invoice | BuyCam</title>

</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <?php include "header.php";

            require "connection.php";

            if (isset($_SESSION["u"])) {
                $umail = $_SESSION["u"]["email"];
                $oid = $_GET["id"];
            ?>


                <!-- Carousel -->
                <div class="col-12">
                    <div class="row">

                        <div id="carouselExampleAutoplaying" class="carousel slide m-0 p-0 d-lg-block d-none" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="resource/invoice_img.jpg" class="d-block w-100 invoice-img" />
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- Carousel -->

                <div class="col-12" style="background-color: #f2f2f2;">
                    <div class="row">

                        <div class="col-12 mt-2 btn-toolbar justify-content-end">
                            <button class="btn btn-outline-warning me-2 text-dark fw-bold" onclick="printInvoice();"><i class="bi bi-printer-fill"></i> Print</button>
                        </div>

                        <div class="col-12">
                            <hr />
                        </div>

                        <div class="col-12" id="page">
                            <div class="row">

                                <div class="col-6">
                                    <div class="ms-2 mt-3 invoiceImage"></div>
                                </div>

                                <div class="col-6">
                                    <div class="row">
                                        <div class="col-12 text-end">
                                            <h2 class="fw-bold" style="color: #d18800;">BuyCam</h2>
                                        </div>
                                        <div class="col-12 fw-bold text-end">
                                            <span>3rd Floor, Majestic City, Galle Road, Colombo</span><br />
                                            <span>+94 112 55 778</span><br />
                                            <span>buycam@gmail.com</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <hr class="border border-1 border-primary" />
                                </div>

                                <div class="col-12 mb-4">
                                    <div class="row">
                                        <div class="col-6">
                                            <h5 class="fw-bold">INVOICE TO :</h5>

                                            <?php

                                            $address_rs = Database::search("SELECT * FROM `user_has_address` WHERE `user_email`='" . $umail . "'");
                                            $address_data = $address_rs->fetch_assoc();

                                            ?>

                                            <h2><?php echo ($_SESSION["u"]["fname"] . " " . $_SESSION["u"]["lname"]); ?></h2>
                                            <span><?php echo ($address_data["line_1"] . " " . $address_data["line_2"]); ?></span><br />
                                            <span><?php echo ($umail); ?></span>
                                        </div>

                                        <?php

                                        $invoice_rs = Database::search("SELECT * FROM `invoice` WHERE `order_id`='" . $oid . "'");
                                        $invoice_data = $invoice_rs->fetch_assoc();

                                        ?>

                                        <div class="col-6 text-end mt-4">
                                            <h1 class="text-primary">INVOICE 0<?php echo $invoice_data["id"]; ?></h1>
                                            <span class="fw-bold">Date & Time of Invoice : </span><br />
                                            <span><?php echo $invoice_data["date"]; ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="row ps-5 pe-5 pt-2">
                                        <div class="col-12">

                                            <table class="table">

                                                <thead>
                                                    <tr class="border border-1 border-secondery" style="background-color: #e0e0e0;">
                                                        <th class="text-center">#</th>
                                                        <th class="text-center">Order ID & Product</th>
                                                        <th class="text-center">Unit Price</th>
                                                        <th class="text-center">Quantity</th>
                                                        <th class="text-center">Price</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="text-center pt-4 fs-5 border border-0 border-bottom border-end border-2"><?php echo $invoice_data["id"]; ?></td>
                                                        <td class="border border-0 border-bottom border-end border-2">
                                                            <span class="fw-bold text-decoration-underline text-black-50 p-2">0<?php echo ($oid); ?></span><br />

                                                            <?php

                                                            $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $invoice_data["product_id"] . "'");
                                                            $product_data = $product_rs->fetch_assoc();

                                                            ?>

                                                            <span class="fw-bold fs-5 p-2"><?php echo ($product_data["title"]); ?></span>
                                                        </td>
                                                        <td class="fw-bold fs-6 text-end pt-4 text-center border border-0 border-bottom border-end border-2">Rs. <?php echo ($product_data["price"]); ?> .00</td>
                                                        <td class="fw-bold fs-6 text-end pt-4 text-center border border-0 border-bottom border-end border-2"><?php echo $invoice_data["qty"]; ?></td>
                                                        <td class="fw-bold fs-6 text-end pt-4 text-center">Rs. <?php echo $invoice_data["total"]; ?> .00</td>
                                                    </tr>
                                                </tbody>
                                                <tfoot>

                                                    <?php

                                                    $city_rs = Database::search("SELECT * FROM `city` WHERE `id`='" . $address_data["city_id"] . "'");
                                                    $city_data = $city_rs->fetch_assoc();

                                                    $delivery = 0;

                                                    if ($city_data["district_id"] == 2) {
                                                        $delivery = $product_data["delivery_fee_colombo"];
                                                    } else {
                                                        $delivery = $product_data["delivery_fee_other"];
                                                    }

                                                    $t = $invoice_data["total"];
                                                    $g = $t - $delivery;

                                                    ?>

                                                    <tr>
                                                        <td colspan="3" class="border-0"></td>
                                                        <td class="fs-5 text-end fw-bold">SUBTOTAL</td>
                                                        <td class="text-end">Rs. <?php echo ($g); ?> .00</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="3" class="border-0"></td>
                                                        <td class="fs-5 text-end fw-bold border-dark">Delivery Fee</td>
                                                        <td class="text-end border-dark">Rs. <?php echo ($delivery); ?> .00</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="3" class="border-0"></td>
                                                        <td class="fs-5 text-end fw-bold border-dark text-success">GRAND TOTAL</td>
                                                        <td class="text-end border-dark text-success">Rs. <?php echo ($t); ?> .00</td>
                                                    </tr>
                                                </tfoot>

                                            </table>

                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mt-2 text-center">
                                    <span class="fs-3 fw-bold" style="color: #d18800;">Thank You for shopping with us !</span>
                                </div>

                                <div class="col-12">
                                    <hr class="border border-1 border-primary" />
                                </div>

                                <div class="col-12 text-center mb-3">
                                    <label class="form-label fs-5 text-black-50 fw-bold">
                                        Invoice was created on a computer and is valid without the Signature and Seal.
                                    </label>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

            <?php
            }
            ?>

            <?php include "footer.php"; ?>

        </div>
    </div>

    <script src="script.js"></script>
    <script src="bootstrap.bundle.js"></script>
</body>

</html>