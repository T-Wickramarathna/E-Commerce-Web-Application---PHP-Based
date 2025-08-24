<?php

require "connection.php";

$txt = $_POST["t"];

$query = "SELECT * FROM `product`";

if (!empty($txt)) {
    $query .= " WHERE `title` LIKE '%" . $txt . "%'";
}

?>

<?php


if ("0" != ($_POST["page"])) {
    $pageno = $_POST["page"];
} else {
    $pageno = 1;
}

$product_rs = Database::search($query);
$product_num = $product_rs->num_rows;

$results_per_page = 6;
$number_of_pages = ceil($product_num / $results_per_page);

$page_results = ($pageno - 1) * $results_per_page;
$selected_rs =  Database::search($query . " LIMIT " . $results_per_page . " OFFSET " . $page_results . "");

$selected_num = $selected_rs->num_rows;

for ($x = 0; $x < $selected_num; $x++) {
    $selected_data = $selected_rs->fetch_assoc();

?>
    <div class="card mb-3 border-0 card-item">
        <div class="row g-0 p-3">
            <div class="col-lg-3 col-12">
                <a href="<?php echo ("singleProductView.php?id=" . $selected_data["id"]); ?>">
                    <img src="resource/canon/canon_6d.jpg" class="img-fluid rounded-start" style="height: 200px;" />
                </a>
            </div>
            <div class="col-lg-9 col-12">
                <div class="row">
                    <div class="col-lg-8 col-12">
                        <div class="row">
                            <h4 class="card-title fw-bold text-dark"><?php echo ($selected_data["title"]); ?></h4>
                            <span class="mt-3 fs-6 fw-bold text-black-50">Key Features</span>
                            <ul>
                                <li class="text-black-50 <?php if (empty($selected_data["kf_1"])) {
                                                                echo ("d-none");
                                                            } else {
                                                                echo ("d-block");
                                                            } ?>"><?php echo ($selected_data["kf_1"]); ?></li>
                                <li class="text-black-50 <?php if (empty($selected_data["kf_2"])) {
                                                                echo ("d-none");
                                                            } else {
                                                                echo ("d-block");
                                                            } ?>"><?php echo ($selected_data["kf_2"]); ?></li>
                                <li class="text-black-50 <?php if (empty($selected_data["kf_3"])) {
                                                                echo ("d-none");
                                                            } else {
                                                                echo ("d-block");
                                                            } ?>"><?php echo ($selected_data["kf_3"]); ?></li>
                                <li class="text-black-50 <?php if (empty($selected_data["kf_4"])) {
                                                                echo ("d-none");
                                                            } else {
                                                                echo ("d-block");
                                                            } ?>"><?php echo ($selected_data["kf_4"]); ?></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-12">
                        <div class="row text-start">

                            <?php

                            $price = $selected_data["price"];
                            $adding_price = ($price / 100) * 5;
                            $new_price = $price + $adding_price;
                            $difference = $new_price - $price;
                            $percentage = ($difference / $price) * 100;

                            ?>

                            <span class="fs-4 fw-bold text-dark">Rs. <?php echo ($selected_data["price"]); ?>.00</span>
                            <span class="fs-6 text-black-50 text-decoration-line-through">Rs. <?php echo ($new_price); ?>.00</span>
                            <span class="text-info">You save <span class="fs-5 fw-bold text-info"> Rs. <?php echo ($difference); ?>.00 (<?php echo ($percentage); ?>%)</span></span> <br />
                            <div class="col-12 mt-2 d-grid">
                                <button class="btn btn-outline-success" onclick="addToCart(<?php echo ($product_data['id']); ?>);">Add To Cart</button>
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

<div class="offset-2 offset-lg-3 col-8 col-lg-6 text-center mb-3">
    <nav aria-label="Page navigation example">
        <ul class="pagination pagination-lg justify-content-center">
            <li class="page-item">
                <a class="page-link" <?php if ($pageno <= 1) {
                                            echo ("#");
                                        } else {
                                        ?> onclick="basicSearch(<?php echo ($pageno - 1) ?>);" <?php
                                                                                                } ?> aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>
            <?php

            for ($x = 1; $x <= $number_of_pages; $x++) {
                if ($x == $pageno) {
            ?>
                    <li class="page-item active">
                        <a class="page-link" onclick="basicSearch(<?php echo ($x) ?>);"><?php echo $x; ?></a>
                    </li>
                <?php
                } else {
                ?>
                    <li class="page-item">
                        <a class="page-link" onclick="basicSearch(<?php echo ($x) ?>);"><?php echo $x; ?></a>
                    </li>
            <?php
                }
            }

            ?>

            <li class="page-item">
                <a class="page-link" <?php if ($pageno >= $number_of_pages) {
                                            echo ("#");
                                        } else {
                                        ?> onclick="basicSearch(<?php echo ($pageno + 1) ?>);" <?php
                                                                                                } ?> aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>