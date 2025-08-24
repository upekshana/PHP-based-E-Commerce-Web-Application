<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Selling History | mobile</title>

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

                            <div class="col-12 col-lg-2 bg-light border rounded shadow p-3">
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

                                    <div class="col-12 mt-2 mt-lg-0">
                                        <span class="fs-2 fw-bold"><i class="bi bi-clock-history fs-2"></i> Selling History</span>
                                    </div>

                                    <div class="col-12">
                                        <div class="row">

                                            <div class="col-12 col-lg-2 bg-light border rounded shadow mt-4 mb-4 mx-lg-2">
                                                <div class="row p-3">

                                                    <div class="col-12">
                                                        <span class="fs-4 fw-bold">Search by</span>
                                                    </div>

                                                    <div class="col-12 mt-3">
                                                        <span class="fw-bold">Invoice ID :</span>
                                                    </div>

                                                    <div class="col-12 mt-1">
                                                        <input type="text" class="form-control" id="invoice_id" onkeyup="searchByInvoiceId();"/>
                                                    </div>

                                                    <div class="col-12 mt-3">
                                                        <span class="fw-bold">From Date :</span>
                                                    </div>

                                                    <div class="col-12 mt-1">
                                                        <input type="date" class="form-control" id="fromDate"/>
                                                    </div>

                                                    <div class="col-12 mt-3">
                                                        <span class="fw-bold">To Date :</span>
                                                    </div>

                                                    <div class="col-12 mt-1">
                                                        <input type="date" class="form-control" id="toDate"/>
                                                    </div>

                                                    <div class="col-12 d-grid mt-3">
                                                        <button class="fw-bold btn btn-warning" onclick="sellingHistorySearch();">Search</button>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-12 col-lg-9 mt-4 mb-5 mx-lg-5">
                                                <div class="row">

                                                    <div class="col-12 bg-light border rounded">
                                                        <div class="row">

                                                            <div class="col-3 col-lg-4 text-center mt-2 mb-2">
                                                                <span class="fw-bold">PRODUCT</span>
                                                            </div>

                                                            <div class="col-3 text-center mt-2 mb-2">
                                                                <span class="fw-bold">BUYER</span>
                                                            </div>

                                                            <div class="col-2 col-lg-2 text-center mt-2 mb-2">
                                                                <span class="fw-bold">PRICE</span>
                                                            </div>

                                                            <div class="col-2 col-lg-1 text-center mt-2 mb-2">
                                                                <span class="fw-bold">QUANTITY</span>
                                                            </div>

                                                            <div class="col-3 col-lg-2 text-center mt-2 mb-2">
                                                                <span class="fw-bold">SOLD DATE & TIME</span>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-12" id="results">
                                                        <div class="row">
                                                            <?php

                                                            $invoice_rs = Database::search("SELECT * FROM `invoice`");
                                                            $invoice_num = $invoice_rs->num_rows;

                                                            for ($x = 0; $x < $invoice_num; $x++) {
                                                                $invoice_data = $invoice_rs->fetch_assoc();

                                                                $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $invoice_data["product_id"] . "'");
                                                                $product_data = $product_rs->fetch_assoc();
                                                            ?>
                                                                <div class="col-3 col-lg-4">
                                                                    <div class="row">

                                                                        <div class="col-12 col-lg-4 text-center mt-3 mb-3">
                                                                            <?php

                                                                            $image = array();

                                                                            $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $product_data["id"] . "'");
                                                                            $image_data = $image_rs->fetch_assoc();

                                                                            ?>
                                                                            <a href="<?php echo ("singleProductView.php?id=" . $product_data["id"]); ?>">
                                                                                <img src="<?php echo ($image_data["path"]); ?>" style="height: 100px;">
                                                                            </a>
                                                                        </div>

                                                                        <div class="col-12 col-lg-8 text-center mt-0 mb-3 mt-lg-5 mb-lg-5">
                                                                            <a href="<?php echo ("singleProductView.php?id=" . $product_data["id"]); ?>" class="text-decoration-none link-dark">
                                                                                <span><?php echo ($product_data["title"]); ?></span>
                                                                            </a>
                                                                        </div>

                                                                    </div>
                                                                </div>

                                                                <?php

                                                                $user_rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $invoice_data["user_email"] . "'");
                                                                $user_data = $user_rs->fetch_assoc();

                                                                ?>

                                                                <div class="col-3 text-center mt-5 mb-5">
                                                                    <span><?php echo ($user_data["fname"] . " " . $user_data["lname"]); ?></span>
                                                                </div>

                                                                <div class="col-2 text-center mt-5 mb-5">
                                                                    <span>Rs.<?php echo ($invoice_data["total"]); ?></span>
                                                                </div>

                                                                <div class="col-2 col-lg-1 text-center mt-5 mb-5">
                                                                    <span class="fw-bold"><?php echo ($invoice_data["qty"]); ?></span>
                                                                </div>

                                                                <div class="col-2 text-center mt-5 mb-5">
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

                                        </div>
                                    </div>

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