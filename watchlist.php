<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Watchlist | mobile</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/logo.png" />
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <?php include "header.php"; ?>

            <div class="col-12">
                <div class="row">

                    <div class="col12 text-center mt-3">
                        <h2 class="fw-bold">Watchlist <i class="bi bi-heart fs-3"></i></h2>
                    </div>

                    <?php

                    require "connection.php";

                    $email = $_SESSION["u"]["email"];

                    $watchlist_rs = Database::search("SELECT * FROM `watchlist` WHERE `user_email`='" . $email . "'");
                    $watchlist_num = $watchlist_rs->num_rows;

                    if ($watchlist_num == 0) {
                    ?>
                        <div class="col-12 mt-5 mb-5">
                            <div class="row">

                                <div class="offset-1 offset-lg-2 col-10 col-lg-8 bg-light rounded border">
                                    <label class="form-label fw-bold mt-2"><i class="bi bi-info-circle"></i> Your watchlist is empty.</label>
                                </div>

                                <div class="offset-1 offset-lg-2 col-4 col-lg-2 mt-5 d-grid">
                                    <a href="index.php" class="btn btn-warning fw-bold"><i class="bi bi-arrow-left fs-5"></i> Back to shop</a>
                                </div>

                            </div>
                        </div>

                    <?php

                    } else {
                    ?>
                        <div class="offset-1 offset-lg-2 col-10 col-lg-8 bg-light rounded border mt-3">
                            <div class="row">
                                <div class="col-7 col-lg-4 text-center mt-2 mb-2">
                                    <span class="fw-bold">PRODUCT</span>
                                </div>
                            </div>
                        </div>

                        <div class="offset-1 offset-lg-2 col-10 col-lg-8 mb-5">
                            <div class="row">
                                <?php

                                for ($x = 0; $x < $watchlist_num; $x++) {
                                    $watchlist_data = $watchlist_rs->fetch_assoc();

                                    $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $watchlist_data["product_id"] . "'");
                                    $product_data = $product_rs->fetch_assoc();
                                ?>
                                    <div class="col-1 mt-3 mb-3">
                                        <?php

                                        $image = array();

                                        $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $product_data["id"] . "'");
                                        $image_data = $image_rs->fetch_assoc();

                                        ?>
                                        <a href="<?php echo ("singleProductView.php?id=" . $product_data["id"]); ?>">
                                            <img src="<?php echo ($image_data["path"]) ?>" style="height: 100px;">
                                        </a>
                                    </div>

                                    <div class="offset-2 offset-lg-0 col-4 text-center mt-5 mb-5">
                                        <a href="<?php echo ("singleProductView.php?id=" . $product_data["id"]); ?>" class="text-decoration-none link-dark">
                                            <span><?php echo ($product_data["title"]); ?></span>
                                        </a>
                                    </div>

                                    <?php

                                    $cart_rs = Database::search("SELECT * FROM `cart` WHERE `product_id`='" . $product_data["id"] . "' AND 
                                    `user_email`='" . $email . "'");
                                    $cart_num = $cart_rs->num_rows;

                                    if ($cart_num == 1) {
                                    ?>
                                        <div class="offset-3 offset-lg-5 col-1 text-center mt-5 mb-5">
                                            <i class="bi bi-cart-check fs-3" onclick="addToCart(<?php echo ($product_data['id']); ?>);"></i>
                                        </div>
                                    <?php
                                    } else {
                                    ?>
                                        <div class="offset-3 offset-lg-5 col-1 text-center mt-5 mb-5">
                                            <i class="bi bi-cart-plus fs-3" onclick="addToCart(<?php echo ($product_data['id']); ?>);"></i>
                                        </div>
                                    <?php
                                    }
                                    ?>

                                    <div class="col-1 text-center mt-5 mb-5">
                                        <i class="bi bi-trash3 fs-4" onclick='removeFromWatchlist(<?php echo ($watchlist_data["id"]); ?>);'></i>
                                    </div>

                                    <hr />
                                <?php
                                }
                                ?>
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