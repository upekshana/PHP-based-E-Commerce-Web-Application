<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cart | mobile</title>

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
                <div class="row px-2">

                    <div class="col-12 text-center mt-3">
                        <h2 class="fw-bold">Cart <i class="bi bi-cart fs-3"></i></h2>
                    </div>

                    <?php

                    require "connection.php";

                    $email = $_SESSION["u"]["email"];

                    $subtotal = 0;

                    $cart_rs = Database::search("SELECT * FROM `cart` WHERE `user_email`='" . $email . "'");
                    $cart_num = $cart_rs->num_rows;

                    if ($cart_num == 0) {
                    ?>
                        <div class="col-12 mt-5 mb-5">
                            <div class="row">

                                <div class="offset-1 offset-lg-2 col-10 col-lg-8 bg-light rounded border">
                                    <label class="form-label fw-bold mt-2"><i class="bi bi-info-circle"></i> Your cart is empty.</label>
                                </div>

                                <div class="offset-1 offset-lg-2 col-4 col-lg-2 mt-5 d-grid">
                                    <a href="index.php" class="btn btn-warning fw-bold"><i class="bi bi-arrow-left fs-5"></i> Back to shop</a>
                                </div>

                            </div>
                        </div>
                    <?php
                    } else {
                    ?>
                        <div class="col-12 col-lg-8 mt-3 mb-5">
                            <div class="row">

                                <div class="col-12 bg-light rounded border">
                                    <div class="row">

                                        <div class="col-5 text-center mt-2 mb-2">
                                            <span class="fw-bold">PRODUCT</span>
                                        </div>

                                        <div class="col-2 text-center mt-2 mb-2">
                                            <span class="fw-bold">PRICE</span>
                                        </div>

                                        <div class="col-2 text-center mt-2 mb-2">
                                            <span class="fw-bold">QUANTITY</span>
                                        </div>

                                        <div class="col-2 text-center mt-2 mb-2">
                                            <span class="fw-bold">SUBTOTAL</span>
                                        </div>

                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="row">
                                        <?php
                                        for ($x = 0; $x < $cart_num; $x++) {
                                            $cart_data = $cart_rs->fetch_assoc();

                                            $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $cart_data["product_id"] . "'");
                                            $product_data = $product_rs->fetch_assoc();

                                            $subtotal = $subtotal + ($product_data["price"] * $cart_data["qty"]);
                                        ?>
                                            <div class="col-1 mt-3 mb-3">
                                                <?php

                                                $image = array();

                                                $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $product_data["id"] . "'");
                                                $image_data = $image_rs->fetch_assoc();

                                                ?>
                                                <a href="<?php echo ("singleProductView.php?id=" . $product_data["id"]); ?>">
                                                    <img src="<?php echo ($image_data["path"]); ?>" style="height: 100px;">
                                                </a>
                                            </div>

                                            <div class="offset-1 offset-lg-0 col-3 col-lg-4 text-center mt-5 mb-5">
                                                <a href="<?php echo ("singleProductView.php?id=" . $product_data["id"]); ?>" class="text-decoration-none link-dark">
                                                    <span><?php echo ($product_data["title"]); ?></span>
                                                </a>
                                            </div>

                                            <div class="col-2 text-center mt-5 mb-5">
                                                <span>Rs.<?php echo ($product_data["price"]); ?></span>
                                            </div>

                                            <div class="col-2 text-center mt-5 mb-5">
                                                <input type="number" class="border px-2" id="qty" style="border-radius: 10px; height: 30px; width: 70px;" value="<?php echo ($cart_data["qty"]); ?>">
                                            </div>

                                            <div class="col-2 text-center mt-5 mb-5">
                                                <span class="fw-bold">Rs.<?php echo ($product_data["price"] * $cart_data["qty"]); ?></span>
                                            </div>

                                            <div class="col-1 text-center mt-5 mb-5">
                                                <i class="bi bi-trash3 fs-5" onclick="removeFromCart(<?php echo ($cart_data['id']); ?>);"></i>
                                            </div>

                                            <hr />
                                        <?php
                                        }
                                        ?>
                                        <div class="offset-8 offset-lg-10 col-4 col-lg-2 d-grid mt-3">
                                            <button class="btn btn-warning fw-bold" onclick="addToCart(<?php echo ($product_data['id']); ?>);">
                                                <i class="bi bi-arrow-repeat fs-5"></i> Update Cart
                                            </button>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-12 col-lg-4 mt-3 mb-5">
                            <div class="row px-1 px-lg-3">

                                <div class="col-12 border rounded bg-light shadow">
                                    <div class="row p-3">

                                        <div class="col-12 text-center mt-2">
                                            <label class="form-label fw-bold fs-4">CART TOTALS</label>
                                        </div>

                                        <div class="col-6 mt-4">
                                            <span class="fw-bold">Subtotal</span>
                                        </div>

                                        <div class="col-6 text-end mt-4">
                                            <span>Rs.<?php echo ($subtotal); ?></span>
                                        </div>

                                        <div class="col-12">
                                            <hr />
                                        </div>

                                        <div class="col-6 mt-3">
                                            <span class="fw-bold">Shipping</span>
                                        </div>

                                        <div class="col-6 text-end mt-3">
                                            <span>Rs.<?php echo ($product_data["delivery_fee"]); ?></span>
                                        </div>

                                        <div class="col-12">
                                            <hr />
                                        </div>

                                        <div class="col-6 mt-3">
                                            <span class="fs-5 fw-bold">Total</span>
                                        </div>

                                        <div class="col-6 text-end mt-3">
                                            <span class="fs-5 fw-bold" id="total">Rs.<?php echo ($subtotal) + ($product_data["delivery_fee"]); ?></span>
                                        </div>

                                        <div class="col-12 d-grid mt-4 mb-2">
                                            <button class="btn btn-warning fw-bold" type="submit" id="payhere-payment" onclick="buyNow(<?php echo $product_data['id'] ?>);">
                                                <i class="bi bi-file-earmark-check fs-5"></i> Proceed To Checkout
                                            </button>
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

            <?php include "footer.php"; ?>

        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
    <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>
</body>

</html>