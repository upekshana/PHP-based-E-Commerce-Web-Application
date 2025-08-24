<?php

require "connection.php";

if (isset($_GET["id"])) {

    $product_id = $_GET["id"];

    $product_rs = Database::search("SELECT * FROM `product` INNER JOIN `colour` ON `colour`.`id`=`product`.`colour_id` WHERE `product`.`id`='" . $product_id . "'");
    $product_data = $product_rs->fetch_assoc();
?>
    <!DOCTYPE html>

    <html>

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?php echo ($product_data["title"]); ?> | mobile</title>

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
                        <?php

                        $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $product_id . "'");
                        $image_data = $image_rs->fetch_assoc();

                        ?>
                        <div class="offset-lg-2 col-12 col-lg-4 mt-5 mb-5">
                            <img src="<?php echo ($image_data["path"]); ?>" style="height: 500px;">
                        </div>

                        <div class="col-12 col-lg-6 mt-5">
                            <div class="row">

                                <div class="col-12 mt-5">
                                    <span class="fs-1 fw-bold"><?php echo ($product_data["title"]); ?></span>
                                </div>

                                <div class="col-12 mt-4">
                                    <span class="fs-4 fw-bold">Rs. <?php echo ($product_data["price"]); ?></span>
                                </div>

                                <div class="col-12 mt-4">
                                    <span><?php echo ($product_data["description"]); ?></span>
                                </div>

                                <div class="col-12 mt-4">
                                    <div class="row">

                                        <div class="col-3 col-lg-2">
                                            <span class="fw-bold">Colour :</span>
                                        </div>

                                        <div class="col-9 col-lg-10">
                                            <span><?php echo ($product_data["colour"]); ?></span>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-12 mt-2">
                                    <div class="row">

                                        <div class="col-3 col-lg-2">
                                            <span class="fw-bold">Quantity :</span>
                                        </div>

                                        <div class="col-9 col-lg-10">
                                            <input type="number" class="border px-2" style="border-radius: 10px; width: 90px;" value="1">
                                        </div>

                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <?php

                                    $watchlist_rs = Database::search("SELECT * FROM `watchlist` WHERE `product_id`='" . $product_id . "'");
                                    $watchlist_num = $watchlist_rs->num_rows;

                                    if ($watchlist_num == 1) {
                                    ?>
                                        <button class="btn btn-warning">
                                            <i class="bi bi-heart fs-5"></i><i class="bi bi-check"></i>
                                        </button>
                                    <?php
                                    } else {
                                    ?>
                                        <button class="btn btn-warning fw-bold" onclick='addToWatchlist(<?php echo ($product_id); ?>)'>
                                            <i class="bi bi-heart fs-5"></i>+ Add to Watchlist
                                        </button>
                                    <?php
                                    }

                                    $cart_rs = Database::search("SELECT * FROM `cart` WHERE `product_id`='" . $product_id . "'");
                                    $cart_num = $cart_rs->num_rows;

                                    if ($cart_num == 1) {
                                    ?>
                                        <button class="btn btn-warning" onclick="addToCart(<?php echo ($product_id); ?>);">
                                            <i class="bi bi-cart-check fs-5"></i>
                                        </button>
                                    <?php
                                    } else {
                                    ?>
                                        <button class="btn btn-warning fw-bold" onclick="addToCart(<?php echo ($product_id); ?>);">
                                            <i class="bi bi-cart-plus fs-5"></i> Add to Cart
                                        </button>
                                    <?php
                                    }
                                    ?>
                                </div>

                            </div>
                        </div>

                        <div class="col-12 mb-5">
                            <div class="row">

                                <div class="col-12">
                                    <span class="fs-3 fw-bold">Related Products</span>
                                </div>

                                <div class="col-12 mt-4">
                                    <div class="row justify-content-center gap-0 gap-lg-5">

                                        <?php

                                        $product_rs = Database::search("SELECT * FROM `product` WHERE `id`!='".$product_id."' AND 
                                        `brand_id`='".$product_data["brand_id"]."' AND `status_id`='1' ORDER BY `datetime_added` DESC LIMIT 5 OFFSET 0");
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
                                                        <h5 class="card-title fw-bold"><?php echo ($product_data["title"]); ?></h5>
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

                    </div>
                </div>

                <?php include "footer.php"; ?>

            </div>
        </div>

        <script src="bootstrap.bundle.js"></script>
        <script src="script.js"></script>
    </body>

    </html>
<?php
} else {
    header("Location:index.php");
}
?>