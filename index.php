<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Home | mobile</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/logo.png" />
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <?php include "header.php"; ?>

            <div class="col-12 justify-content-center">
                <div class="row">

                    <div class="offset-lg-3 col-12 col-lg-6">
                        <div class="input-group mt-3 mb-3">
                            <select class="form-select" style="max-width: 200px;" id="select">
                                <option value="0">All Brands</option>
                                <?php

                                require "connection.php";

                                $brand_rs = Database::search("SELECT * FROM `brand`");
                                $brand_num = $brand_rs->num_rows;

                                for ($x = 0; $x < $brand_num; $x++) {
                                    $brand_data = $brand_rs->fetch_assoc();
                                ?>
                                    <option value="<?php echo ($brand_data["id"]); ?>"><?php echo ($brand_data["name"]); ?></option>
                                <?php
                                }
                                ?>
                            </select>
                            <input type="text" class="form-control" placeholder="Enter a key word..." id="input">
                        </div>
                    </div>

                    <div class="col-12 col-lg-1 d-grid mt-3 mb-3">
                        <button class="btn btn-warning fw-bold" onclick="search(0);"><i class="bi bi-search"></i> Search</button>
                    </div>

                </div>
            </div>

            <div class="col-12" id="searchResults">
                <div class="row">

                    <div class="col-12 d-none d-lg-block mb-5">
                        <div class="row">

                            <div id="carouselExampleSlidesOnly" class="carousel slide p-0" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="resources/slide_images/slide_img1.png" class="d-block w-100" style="height: 525px;">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="resources/slide_images/slide_img2.jpg" class="d-block w-100" style="height: 525px;">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="resources/slide_images/slide_img3.webp" class="d-block w-100" style="height: 525px;">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <?php

                    $brand_rs = Database::search("SELECT * FROM `brand`");
                    $brand_num = $brand_rs->num_rows;

                    for ($y = 0; $y < $brand_num; $y++) {
                        $brand_data = $brand_rs->fetch_assoc();
                    ?>
                        <div class="col-12 mb-3">
                            <label class="form-label fw-bold fs-3"><?php echo ($brand_data["name"]); ?></label>
                        </div>

                        <div class="col-12 mb-5">
                            <div class="row">

                                <div class="col-12">
                                    <div class="row justify-content-center gap-0 gap-lg-5">

                                        <?php

                                        $product_rs = Database::search("SELECT * FROM `product` WHERE `brand_id`='" . $brand_data["id"] . "' AND
                                        `status_id`='1' ORDER BY `datetime_added` DESC LIMIT 5 OFFSET 0");
                                        $product_num = $product_rs->num_rows;

                                        for ($z = 0; $z < $product_num; $z++) {
                                            $product_data = $product_rs->fetch_assoc();

                                            if ($product_data["qty"] > 0) {
                                        ?>
                                                <div class="card col-6 col-lg-2 border-0">
                                                    <?php

                                                    $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $product_data["id"] . "'");
                                                    $image_data = $image_rs->fetch_assoc();

                                                    ?>
                                                    <a href="<?php echo ("singleProductView.php?id=" . $product_data["id"]); ?>"><img src="<?php echo ($image_data["path"]); ?>" class="card-img-top product" /></a>
                                                    <div class="card-body text-center">
                                                        <a href="<?php echo ("singleProductView.php?id=" . $product_data["id"]); ?>" class="text-decoration-none link-dark">
                                                            <h5 class="card-title fw-bold"><?php echo ($product_data["title"]); ?></h5>
                                                        </a>
                                                        <p class="card-text fs-4 fw-bold">Rs. <?php echo ($product_data["price"]); ?>.00</p>

                                                        <?php

                                                        $watchlist_rs = Database::search("SELECT * FROM `watchlist` WHERE `product_id`='" . $product_data["id"] . "'");
                                                        $watchlist_num = $watchlist_rs->num_rows;

                                                        if ($watchlist_num == 1) {
                                                        ?>
                                                            <button class="btn btn-light border">
                                                                <i class="bi bi-heart fs-3"></i><i class="bi bi-check-lg"></i>
                                                            </button>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <button class="btn btn-light border fs-5" onclick='addToWatchlist(<?php echo ($product_data["id"]); ?>)'>
                                                                <i class="bi bi-heart fs-3"></i>+
                                                            </button>
                                                        <?php
                                                        }

                                                        $cart_rs = Database::search("SELECT * FROM `cart` WHERE `product_id`='" . $product_data["id"] . "'");
                                                        $cart_num = $cart_rs->num_rows;

                                                        if ($cart_num == 1) {
                                                        ?>
                                                            <button class="btn btn-light border" onclick="addToCart(<?php echo ($product_data['id']); ?>);">
                                                                <i class="bi bi-cart-check fs-3"></i>
                                                            </button>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <button class="btn btn-light border" onclick="addToCart(<?php echo ($product_data['id']); ?>);">
                                                                <i class="bi bi-cart-plus fs-3"></i>
                                                            </button>
                                                        <?php
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            <?php

                                            } else {

                                            ?>
                                                <div class="card col-6 col-lg-2 border-0">
                                                    <?php

                                                    $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $product_data["id"] . "'");
                                                    $image_data = $image_rs->fetch_assoc();

                                                    ?>
                                                    <h4><span class="badge bg-danger">OUT OF STOCK</span></h4>
                                                    <a href="<?php echo ("singleProductView.php?id=" . $product_data["id"]); ?>"><img src="<?php echo ($image_data["path"]); ?>" class="card-img-top product" /></a>
                                                    <div class="card-body text-center">
                                                        <a href="<?php echo ("singleProductView.php?id=" . $product_data["id"]); ?>" class="text-decoration-none link-dark">
                                                            <h5 class="card-title fw-bold"><?php echo ($product_data["title"]); ?></h5>
                                                        </a>
                                                        <p class="card-text fs-4 fw-bold">Rs. <?php echo ($product_data["price"]); ?>.00</p>
                                                        <?php

                                                        $watchlist_rs = Database::search("SELECT * FROM `watchlist` WHERE `product_id`='" . $product_data["id"] . "'");
                                                        $watchlist_num = $watchlist_rs->num_rows;

                                                        if ($watchlist_num == 1) {
                                                        ?>
                                                            <button class="btn btn-light border">
                                                                <i class="bi bi-heart fs-3"></i><i class="bi bi-check-lg"></i>
                                                            </button>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <button class="btn btn-light border fs-5" onclick='addToWatchlist(<?php echo ($product_data["id"]); ?>)'>
                                                                <i class="bi bi-heart fs-3"></i>+
                                                            </button>
                                                        <?php
                                                        }

                                                        $cart_rs = Database::search("SELECT * FROM `cart` WHERE `product_id`='" . $product_data["id"] . "'");
                                                        $cart_num = $cart_rs->num_rows;

                                                        if ($cart_num == 1) {
                                                        ?>
                                                            <button class="btn btn-light border" onclick="addToCart(<?php echo ($product_data['id']); ?>);">
                                                                <i class="bi bi-cart-check fs-3"></i>
                                                            </button>
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <button class="btn btn-light border" onclick="addToCart(<?php echo ($product_data['id']); ?>);">
                                                                <i class="bi bi-cart-plus fs-3"></i>
                                                            </button>
                                                        <?php
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            <?php
                                            }
                                            ?>
                                        <?php
                                        }
                                        ?>

                                    </div>
                                </div>

                            </div>
                        </div>
                    <?php
                    }
                    ?>

                </div>
            </div>

            <?php include "footer.php"; ?>

        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>