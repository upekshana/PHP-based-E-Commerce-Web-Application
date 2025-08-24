<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Products | mobile</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/logo.png" />
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <div class="col-12">
                <div class="row">

                    <div class="col-12 bg-light shadow" style="background-image: linear-gradient(45deg,white,dodgerblue);">
                        <div class="row">

                            <div class="col-1 mt-2 mb-2">
                                <img src="resources/logo.png" style="height: 75px;">
                            </div>

                            <?php
                            session_start();
                            require "connection.php";

                            if (isset($_SESSION["a"])) {

                                $profile_image_rs = Database::search("SELECT * FROM `profile_images` WHERE `user_email`='" . $_SESSION["a"]["email"] . "'");
                                $profile_image_num = $profile_image_rs->num_rows;
                                $profile_image_data = $profile_image_rs->fetch_assoc();

                                if ($profile_image_num == 1) {

                            ?>
                                    <div class="offset-4 offset-lg-8 col-2 col-lg-1 text-end mt-4 mt-lg-3">
                                        <img src="<?php echo ($profile_image_data["path"]) ?>" width="50px" height="50px" class="rounded-circle" />
                                    </div>
                                <?php

                                } else {

                                ?>
                                    <div class="offset-4 offset-lg-8 col-2 col-lg-1 text-end mt-4 mt-lg-3">
                                        <img src="resources/profile_images/user.svg" width="50px" height="50px" class="rounded-circle" />
                                    </div>
                                <?php

                                }

                                ?>

                                <div class="col-3 col-lg-1 mt-4">
                                    <span class="fw-bold"><?php echo ($_SESSION["a"]["fname"] . " " . $_SESSION["a"]["lname"]); ?></span>
                                </div>

                                <div class="col-2 col-lg-1 text-center mt-3">
                                    <div class="col-12" onclick="adminSignOut();">
                                        <a href="#" class="col-12 text-decoration-none text-black"><i class="bi bi-box-arrow-right fs-3"></i></a>
                                    </div>
                                    <div class="col-12" onclick="adminSignOut();">
                                        <a href="#" class="col-12 text-decoration-none text-black fw-bold">Sign Out</a>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>

                        </div>
                    </div>

                    <hr />

                    <div class="col-12">
                        <div class="row p-2">

                            <div class="col-12 col-lg-2 bg-light border shadow rounded p-3">
                                <div class="row">

                                    <nav class="nav flex-column">
                                        <a class="nav-link active text-black" aria-current="page" href="adminPanel.php"><i class="bi bi-speedometer2 fs-5"></i> Dashboard</a>
                                        <a class="nav-link text-black" href="manageProducts.php"><i class="bi bi-phone fs-5"></i> Manage Products</a>
                                        <a class="nav-link text-black" href="manageUsers.php"><i class="bi bi-person-circle fs-5"></i> Manage Users</a>
                                        <a class="nav-link text-black" href="sellingHistory.php"><i class="bi bi-clock-history fs-5"></i> Selling History</a>
                                        <!-- <a class="nav-link text-black" href="chats.php"><i class="bi bi-chat-dots fs-5"></i> Chats</a> -->
                                    </nav>

                                </div>
                            </div>

                            <div class="col-12 col-lg-10">
                                <div class="row">

                                    <div class="col-12">
                                        <div class="row">

                                            <div class="col-6 col-lg-3 mt-3 mt-lg-0">
                                                <span class="fs-2 fw-bold"><i class="bi bi-phone fs-2"></i> Manage Products</span>
                                            </div>

                                            <div class="offset-2 offset-lg-7 col-4 col-lg-2 text-center mt-3 mt-lg-2">
                                                <button class="btn btn-warning fw-bold" onclick="window.location='addProduct.php'">+ Add Products</button>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-12 mt-2">
                                        <div class="row p-3">

                                            <div class="col-12 col-lg-2 bg-light rounded border shadow">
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

                                                            $product_rs = Database::search("SELECT * FROM `product` WHERE `user_email`='" . $_SESSION["a"]["email"] . "'");
                                                            $product_num = $product_rs->num_rows;

                                                            $results_per_page = 5;
                                                            $number_of_pages = ceil($product_num / $results_per_page);

                                                            $page_results = ($pageno - 1) * $results_per_page;
                                                            $selected_rs = Database::search("SELECT * FROM `product` WHERE `user_email`='" . $_SESSION["a"]["email"] . "'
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

                                    <!-- <div class="offset-lg-1 col-12 col-lg-10 mt-4 mb-5">
                                        <div class="row">

                                            <div class="col-12 bg-light border">
                                                <div class="row">

                                                    <div class="col-3 col-lg-4 text-center mt-2 mb-2">
                                                        <span class="fw-bold">PRODUCT</span>
                                                    </div>

                                                    <div class="col-2 text-center mt-2 mb-2">
                                                        <span class="fw-bold">PRICE</span>
                                                    </div>

                                                    <div class="col-2 col-lg-1 text-center mt-2 mb-2">
                                                        <span class="fw-bold">QUANTITY</span>
                                                    </div>

                                                    <div class="col-3 col-lg-2 text-center mt-2 mb-2">
                                                        <span class="fw-bold">REGISTERED DATE & TIME</span>
                                                    </div>

                                                    <div class="col-lg-1"></div>

                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="row">
                                                    <?php
                                                    $product_rs = Database::search("SELECT * FROM `product`");
                                                    $product_num = $product_rs->num_rows;

                                                    for ($x = 0; $x < $product_num; $x++) {
                                                        $product_data = $product_rs->fetch_assoc();
                                                    ?>
                                                        <div class="col-3 col-lg-4">
                                                            <div class="row">

                                                                <div class="col-12 col-lg-1 text-center mt-3 mb-3">
                                                                    <?php

                                                                    $image = array();

                                                                    $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $product_data["id"] . "'");
                                                                    $image_data = $image_rs->fetch_assoc();

                                                                    ?>
                                                                    <a href="<?php echo ("singleProductView.php?id=" . $product_data["id"]); ?>">
                                                                        <img src="<?php echo ($image_data["path"]); ?>" style="height: 100px;">
                                                                    </a>
                                                                </div>

                                                                <div class="col-12 col-lg-11 text-center mt-0 mb-3 mt-lg-5 mb-lg-5">
                                                                    <a href="<?php echo ("singleProductView.php?id=" . $product_data["id"]); ?>" class="text-decoration-none link-dark">
                                                                        <span><?php echo ($product_data["title"]); ?></span>
                                                                    </a>
                                                                </div>

                                                            </div>
                                                        </div>

                                                        <div class="col-2 text-center mt-5 mb-5">
                                                            <span>Rs.<?php echo ($product_data["price"]); ?></span>
                                                        </div>

                                                        <div class="col-2 col-lg-1 text-center mt-5 mb-5">
                                                            <span><?php echo ($product_data["qty"]); ?></span>
                                                        </div>

                                                        <div class="col-2 text-center mt-5 mb-5">
                                                            <span><?php echo ($product_data["datetime_added"]); ?></span>
                                                        </div>

                                                        <div class="col-1 text-center mt-5 mb-5">
                                                            <i class="bi bi-trash3 fs-5" onclick="removeFromPurchasingHistory(<?php echo ($invoice_data['id']); ?>);"></i>
                                                        </div>

                                                        <hr />
                                                    <?php
                                                    }
                                                    ?>
                                                </div>
                                            </div>

                                        </div>
                                    </div> -->

                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>