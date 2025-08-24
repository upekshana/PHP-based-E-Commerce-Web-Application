<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Purchasing History | mobile</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/logo.png" />
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <?php

            include "header.php";

            require "connection.php";

                $invoice_rs = Database::search("SELECT * FROM `invoice` WHERE `user_email`='" . $_SESSION["u"]["email"] . "'");
                $invoice_num = $invoice_rs->num_rows;

            ?>

                <div class="col-12">
                    <div class="row">

                        <div class="col-12 text-center mt-3">
                            <span class="fs-2 fw-bold">Purchase History</span>
                        </div>

                        <?php
                        if ($invoice_num == 0) {
                        ?>

                            <div class="col-12 mt-5 mb-5">
                                <div class="row">

                                    <div class="offset-1 offset-lg-2 col-10 col-lg-8 bg-light rounded border">
                                        <label class="form-label fw-bold mt-2"><i class="bi bi-info-circle"></i> You haven't purchased any product yet.</label>
                                    </div>

                                    <div class="offset-1 offset-lg-2 col-4 col-lg-2 mt-5 d-grid">
                                        <a href="index.php" class="btn btn-warning fw-bold"><i class="bi bi-arrow-left fs-5"></i> Back to shop</a>
                                    </div>

                                </div>
                            </div>
                        <?php
                        } else {
                        ?>
                            <div class="offset-lg-1 col-12 col-lg-10 mt-4 mb-5">
                                <div class="row">

                                    <div class="col-12 bg-light rounded border">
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

                                            <div class="col-2 text-center mt-2 mb-2">
                                                <span class="fw-bold">TOTAL</span>
                                            </div>

                                            <div class="col-3 text-center mt-2 mb-2">
                                                <span class="fw-bold">PURCHASED DATE & TIME</span>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="row">
                                            <?php
                                            for ($x = 0; $x < $invoice_num; $x++) {
                                                $invoice_data = $invoice_rs->fetch_assoc();

                                                $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $invoice_data["product_id"] . "'");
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
                                                    <span><?php echo ($invoice_data["qty"]); ?></span>
                                                </div>

                                                <div class="col-2 text-center mt-5 mb-5">
                                                    <span class="fw-bold">Rs.<?php echo ($invoice_data["total"]); ?></span>
                                                </div>

                                                <div class="col-3 text-center mt-5 mb-5">
                                                    <span><?php echo ($invoice_data["date"]); ?></span>
                                                </div>

                                                <hr />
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