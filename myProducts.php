<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Products | mobile</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/logo.png" />
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <?php

            include "header.php";

            if (isset($_SESSION["u"])) {

                $email = $_SESSION["u"]["email"];
                $pageno;
            ?>
                <div class="col-12">
                    <div class="row">

                        <div class="col-12 text-center mt-2 mb-1">
                            <h2 class="fw-bold">My Products</h2>
                        </div>

                        <div class="col-12 bg-light border">
                            <div class="row">
                                <div class="col-12 col-lg-1 text-center mt-3 mt-lg-2 mb-lg-2">
                                    <?php

                                    require "connection.php";

                                    $profile_image_rs = Database::search("SELECT * FROM `profile_images` WHERE `user_email`='" . $email . "'");
                                    $profile_image_num = $profile_image_rs->num_rows;
                                    $profile_image_data = $profile_image_rs->fetch_assoc();

                                    if ($profile_image_num == 1) {

                                    ?>

                                        <img src="<?php echo ($profile_image_data["path"]) ?>" width="90px" height="90px" class="rounded-circle" />

                                    <?php

                                    } else {

                                    ?>

                                        <img src="resources/profile_images/user.svg" width="90px" height="90px" class="rounded-circle" />

                                    <?php

                                    }

                                    ?>

                                </div>
                                <div class="col-12 col-lg-2">
                                    <div class="row text-center mt-lg-4">
                                        <div class="col-12">
                                            <span class="fw-bold"><?php echo ($_SESSION["u"]["fname"]) . " " . ($_SESSION["u"]["lname"]); ?></span>
                                        </div>
                                        <div class="col-12">
                                            <span class="text-black-50 fw-bold"><?php echo ($email); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="offset-lg-7 col-12 col-lg-2 text-center mt-3 mb-3 mt-lg-5">
                                    <button class="btn btn-warning fw-bold" onclick="window.location='addProduct.php'">+ Add Products</button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-12">
                    <div class="row p-3">

                        <div class="col-12 col-lg-2 bg-light rounded border">
                            <div class="row">

                                <div class="col-12 text-center mt-3">
                                    <label class="form-label fw-bold fs-3">Filter Products</label>
                                </div>

                                <div class="col-12">
                                    <input type="text" placeholder="Enter a key word..." class="form-control" id="text" />
                                </div>

                                <div class="col-12 mt-3">
                                    <label class="form-label fw-bold">Active Time</label>
                                </div>

                                <div class="col-6 col-lg-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="radio1" id="newest">
                                        <label class="form-check-label" for="newest">
                                            Newest to oldest
                                        </label>
                                    </div>
                                </div>

                                <div class="col-6 col-lg-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="radio1" id="oldest">
                                        <label class="form-check-label" for="oldest">
                                            Oldest to newest
                                        </label>
                                    </div>
                                </div>

                                <div class="col-12 mt-3">
                                    <label class="form-label fw-bold">By quantity</label>
                                </div>

                                <div class="col-6 col-lg-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="radio2" id="qtyHigh">
                                        <label class="form-check-label" for="qtyHigh">
                                            High to low
                                        </label>
                                    </div>
                                </div>

                                <div class="col-6 col-lg-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="radio2" id="qtyLow">
                                        <label class="form-check-label" for="qtyLow">
                                            Low to high
                                        </label>
                                    </div>
                                </div>

                                <div class="col-12 mt-3">
                                    <label class="form-label fw-bold">By condition</label>
                                </div>

                                <div class="col-6 col-lg-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="radio3" id="brandnew">
                                        <label class="form-check-label" for="brandnew">
                                            Brandnew
                                        </label>
                                    </div>
                                </div>

                                <div class="col-6 col-lg-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="radio3" id="used">
                                        <label class="form-check-label" for="used">
                                            Used
                                        </label>
                                    </div>
                                </div>

                                <div class="col-12 text-center mt-3 mb-3">
                                    <div class="row g-2">
                                        <div class="col-6 d-grid">
                                            <button class="btn btn-outline-primary fw-bold" onclick="filter(0);"><i class="bi bi-funnel"></i> Filter</button>
                                        </div>
                                        <div class="col-6 d-grid">
                                            <button class="btn btn-outline-danger fw-bold" onclick="clearFilter();"><i class="bi bi-x-circle"></i> Clear</button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-12 col-lg-10">
                            <div class="row" id="filterResults">
                                <div class="col-12 text-center">
                                    <div class="row justify-content-center">

                                        <?php

                                        if (isset($_GET["page"])) {
                                            $pageno = $_GET["page"];
                                        } else {
                                            $pageno = 1;
                                        }

                                        $product_rs = Database::search("SELECT * FROM `product` WHERE `user_email`='" . $email . "'");
                                        $product_num = $product_rs->num_rows;

                                        $results_per_page = 5;
                                        $number_of_pages = ceil($product_num / $results_per_page);

                                        $page_results = ($pageno - 1) * $results_per_page;
                                        $selected_rs = Database::search("SELECT * FROM `product` WHERE `user_email`='" . $email . "'
                                        LIMIT " . $results_per_page . " OFFSET " . $page_results . "");

                                        $selected_num = $selected_rs->num_rows;

                                        for ($x = 0; $x < $selected_num; $x++) {
                                            $selected_data = $selected_rs->fetch_assoc();

                                        ?>

                                            <div class="card col-6 col-lg-2 border-0">

                                                <?php

                                                $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $selected_data["id"] . "'");
                                                $image_data = $image_rs->fetch_assoc();

                                                ?>

                                                <a href="<?php echo ("singleProductView.php?id=" . $selected_data["id"]); ?>"><img src="<?php echo ($image_data["path"]); ?>" class="card-img-top product" /></a>
                                                <div class="card-body text-center">
                                                    <h5 class="card-title fw-bold"><?php echo ($selected_data["title"]); ?></h5>
                                                    <span class="card-text fw-bold">Rs. <?php echo ($selected_data["price"]); ?>.00</span><br />
                                                    <span class="card-text text-black-50 fw-bold"><?php echo ($selected_data["qty"]); ?> Items left</span>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch" id="switch<?php echo ($selected_data["id"]); ?>" <?php if ($selected_data["status_id"] == 2) { ?>checked<?php } ?> onclick="changeStatus(<?php echo ($selected_data['id']); ?>);" />
                                                        <label class="form-check-label" for="switch<?php echo ($selected_data["id"]); ?>">
                                                            <?php if ($selected_data["status_id"] == 2) { ?>
                                                                Activate
                                                            <?php } else { ?>
                                                                Deactivate
                                                            <?php
                                                            }
                                                            ?>
                                                        </label>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="row g-2">
                                                                <div class="col-6 d-grid">
                                                                    <a href="#" class="btn btn-light border" onclick="sendProductId(<?php echo $selected_data['id']; ?>);"><i class="bi bi-arrow-repeat fs-5"></i></a>
                                                                </div>
                                                                <div class="col-6 d-grid">
                                                                    <button class="btn btn-light border" onclick="deleteProduct(<?php echo $selected_data['id']; ?>);"><i class="bi bi-trash3-fill fs-5"></i></button>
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

                                <div class="offset-2 offset-lg-3 col-8 col-lg-6 text-center mt-4">
                                    <nav aria-label="Page navigation example">
                                        <ul class="pagination pagination-lg justify-content-center">
                                            <li class="page-item">
                                                <a class="page-link" href="<?php if ($pageno <= 1) {
                                                                                echo ("#");
                                                                            } else {
                                                                                echo ("?page=") . ($pageno - 1);
                                                                            } ?>" aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                            </li>
                                            <?php

                                            for ($x = 1; $x <= $number_of_pages; $x++) {
                                                if ($x == $pageno) {

                                            ?>
                                                    <li class="page-item active">
                                                        <a class="page-link" href="<?php echo ("?page=") . ($x); ?>"><?php echo ($x); ?></a>
                                                    </li>
                                                <?php

                                                } else {

                                                ?>
                                                    <li class="page-item">
                                                        <a class="page-link" href="<?php echo ("?page=") . ($x); ?>"><?php echo ($x); ?></a>
                                                    </li>
                                            <?php

                                                }
                                            }

                                            ?>

                                            <li class="page-item">
                                                <a class="page-link" href="<?php if ($pageno >= $number_of_pages) {
                                                                                echo ("#");
                                                                            } else {
                                                                                echo ("?page=") . ($pageno + 1);
                                                                            } ?>" aria-label="Next">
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

            <?php

            } else {
                header("Location:index.php");
            }

            include "footer.php";

            ?>

        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>