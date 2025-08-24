<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Panel | mobile</title>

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

                                    <!-- <div class="nav flex-column nav-pills px-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                        <button class="nav-link active text-start fw-bold" id="v-pills-home-tab" data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home" aria-selected="true"><i class="bi bi-speedometer2 fs-5"></i> Dashboard</button>
                                        <button class="nav-link text-start fw-bold" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="false"><i class="bi bi-phone fs-5"></i> Manage Products</button>
                                        <button class="nav-link text-start fw-bold" id="v-pills-disabled-tab" data-bs-toggle="pill" data-bs-target="#v-pills-disabled" type="button" role="tab" aria-controls="v-pills-disabled" aria-selected="false"><i class="bi bi-person-circle fs-5"></i> Manage Users</button>
                                        <button class="nav-link text-start fw-bold" id="v-pills-messages-tab" data-bs-toggle="pill" data-bs-target="#v-pills-messages" type="button" role="tab" aria-controls="v-pills-messages" aria-selected="false"><i class="bi bi-clock-history fs-5"></i> Selling History</button>
                                        <button class="nav-link text-start fw-bold" id="v-pills-settings-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settings" type="button" role="tab" aria-controls="v-pills-settings" aria-selected="false"><i class="bi bi-chat-dots fs-5"></i> Chats</button>
                                    </div> -->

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

                                    <div class="col-12 mt-3 mt-lg-0">
                                        <span class="fs-2 fw-bold"><i class="bi bi-speedometer2 fs-2"></i> Dashboard</span>
                                    </div>

                                    <?php

                                    $user_rs = Database::search("SELECT * FROM `user`");
                                    $user_num = $user_rs->num_rows;

                                    ?>

                                    <div class="col-12 col-lg-5 mt-3 mb-3 mx-lg-3">
                                        <div class="row gap-1 gap-lg-2">

                                            <div class="offset-2 offset-lg-0 col-4 bg-light rounded border shadow">
                                                <div class="row">

                                                    <div class="col-9 mt-3 mb-3">
                                                        <span class="fs-5 fw-bold">Total Users</span>
                                                    </div>

                                                    <div class="col-3 mt-3 mb-3 text-center">
                                                        <i class="bi bi-people-fill fs-5"></i>
                                                    </div>

                                                    <div class="col-12 text-center mt-3 mb-3">
                                                        <span class="fs-4"><?php echo ($user_num); ?></span>
                                                    </div>

                                                </div>
                                            </div>

                                            <?php

                                            $invoice_rs = Database::search("SELECT * FROM `invoice`");
                                            $invoice_num = $invoice_rs->num_rows;

                                            ?>

                                            <div class="col-4 bg-light rounded border shadow">
                                                <div class="row">

                                                    <div class="col-9 mt-3 mb-3">
                                                        <span class="fs-5 fw-bold">Total Orders</span>
                                                    </div>

                                                    <div class="col-3 mt-3 mb-3 text-center">
                                                        <i class="bi bi-cart-fill fs-5"></i>
                                                    </div>

                                                    <div class="col-12 text-center mt-3 mb-3">
                                                        <span class="fs-4"><?php echo ($invoice_num); ?></span>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <?php

                                    $today = date("Y-m-d");
                                    $thismonth = date("m");
                                    $thisyear = date("Y");

                                    $a = "0";
                                    $b = "0";
                                    $c = "0";
                                    $e = "0";
                                    $f = "0";

                                    for ($x = 0; $x < $invoice_num; $x++) {
                                        $invoice_data = $invoice_rs->fetch_assoc();

                                        $f = $f + $invoice_data["qty"]; //total qty

                                        $d = $invoice_data["date"];
                                        $splitDate = explode(" ", $d); //separate date from time
                                        $pdate = $splitDate[0]; //sold date

                                        if ($pdate == $today) {
                                            $a = $a + $invoice_data["total"];
                                            $c = $c + $invoice_data["qty"];
                                        }

                                        $splitMonth = explode("-", $pdate); //separate date as year,month & date
                                        $pyear = $splitMonth[0]; //year
                                        $pmonth = $splitMonth[1]; //month

                                        if ($pyear == $thisyear) {
                                            if ($pmonth == $thismonth) {
                                                $b = $b + $invoice_data["total"];
                                                $e = $e + $invoice_data["qty"];
                                            }
                                        }
                                    }

                                    ?>

                                    <div class="col-12 col-lg-5 mt-3 mb-5">
                                        <div class="row gap-1 gap-lg-2">

                                            <div class="offset-1 offset-lg-0 col-5 bg-light rounded border shadow">
                                                <div class="row">

                                                    <div class="col-10 mt-3 mb-3">
                                                        <span class="fs-5 fw-bold">Daily Earnings</span>
                                                    </div>

                                                    <div class="col-2 mt-3 mb-3 text-center">
                                                        <i class="bi bi-currency-dollar fs-5"></i>
                                                    </div>

                                                    <div class="col-12 text-center mt-3 mb-3">
                                                        <span class="fs-4">Rs. <?php echo ($a); ?></span>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-5 bg-light rounded border shadow">
                                                <div class="row">

                                                    <div class="col-10 mt-3 mb-3">
                                                        <span class="fs-5 fw-bold">Daily Sellings</span>
                                                    </div>

                                                    <div class="col-2 mt-3 mb-3 text-center">
                                                        <i class="bi bi-phone fs-5"></i>
                                                    </div>

                                                    <div class="col-12 text-center mt-3 mb-3">
                                                        <span class="fs-4"><?php echo ($c); ?> Products</span>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="offset-1 offset-lg-0 col-5 bg-light rounded border shadow">
                                                <div class="row">

                                                    <div class="col-10 mt-3 mb-3">
                                                        <span class="fs-5 fw-bold">Monthly Earnings</span>
                                                    </div>

                                                    <div class="col-2 mt-3 mb-3 text-center">
                                                        <i class="bi bi-currency-dollar fs-5"></i>
                                                    </div>

                                                    <div class="col-12 text-center mt-3 mb-3">
                                                        <span class="fs-4">Rs. <?php echo ($b); ?></span>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-5 bg-light rounded border shadow">
                                                <div class="row">

                                                    <div class="col-10 mt-3 mb-3">
                                                        <span class="fs-5 fw-bold">Monthly Sellings</span>
                                                    </div>

                                                    <div class="col-2 mt-3 mb-3 text-center">
                                                        <i class="bi bi-phone fs-5"></i>
                                                    </div>

                                                    <div class="col-12 text-center mt-3 mb-3">
                                                        <span class="fs-4"><?php echo ($e); ?> Products</span>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="offset-1 offset-lg-0 col-5 bg-light rounded border shadow">
                                                <div class="row">

                                                    <div class="col-10 mt-3 mb-3">
                                                        <span class="fs-5 fw-bold">Total Earnings</span>
                                                    </div>

                                                    <div class="col-2 mt-3 mb-3 text-center">
                                                        <i class="bi bi-currency-dollar fs-5"></i>
                                                    </div>

                                                    <div class="col-12 text-center mt-3 mb-3">
                                                        <span class="fs-4">Rs. <?php echo ($invoice_data["total"]); ?></span>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-5 bg-light rounded border shadow">
                                                <div class="row">

                                                    <div class="col-10 mt-3 mb-3">
                                                        <span class="fs-5 fw-bold">Total Sellings</span>
                                                    </div>

                                                    <div class="col-2 mt-3 mb-3 text-center">
                                                        <i class="bi bi-phone fs-5"></i>
                                                    </div>

                                                    <div class="col-12 text-center mt-3 mb-3">
                                                        <span class="fs-4"><?php echo ($f); ?> Products</span>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <hr>

                                    <div class="col-12 col-lg-5 bg-light rounded border shadow mt-3 mx-lg-3">
                                        <div class="row">

                                            <div class="col-12 mt-3 mb-3">
                                                <span class="fs-5 fw-bold">Best Selling Products <i class="bi bi-phone fs-5"></i></span>
                                            </div>

                                            <?php

                                            $freq_rs = Database::search("SELECT `product_id`,COUNT(`product_id`) AS `value_occurence` FROM `invoice`
                                            WHERE `date` LIKE '%" . $today . "%' GROUP BY `product_id` ORDER BY `value_occurence` DESC LIMIT 1");

                                            $freq_num = $freq_rs->num_rows;

                                            if ($freq_num > 0) {
                                                $freq_data = $freq_rs->fetch_assoc();

                                                $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $freq_data["product_id"] . "'");
                                                $product_data = $product_rs->fetch_assoc();

                                                $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $freq_data["product_id"] . "'");
                                                $image_data = $image_rs->fetch_assoc();

                                                $qty_rs = Database::search("SELECT SUM(`qty`) AS `qty_total` FROM `invoice` 
                                                WHERE `product_id`='" . $freq_data["product_id"] . "' AND `date` LIKE '%" . $today . "%'");
                                                $qty_data = $qty_rs->fetch_assoc();

                                            ?>

                                                <div class="col-12">
                                                    <div class="row p-2">

                                                        <div class="col-2 text-center mt-2 mb-2">
                                                            <img src="<?php echo ($image_data["path"]); ?>" style="height: 50px;">
                                                        </div>

                                                        <div class="col-6 mt-3 mb-3">
                                                            <span><?php echo ($product_data["title"]); ?></span>
                                                        </div>

                                                        <div class="col-2 text-center mt-3 mb-3">
                                                            <span><?php echo ($qty_data["qty_total"]); ?> Items</span>
                                                        </div>

                                                        <div class="col-2 text-center mt-3 mb-3">
                                                            <span>Rs.<?php echo ($qty_data["qty_total"] * $product_data["price"]); ?></span>
                                                        </div>

                                                    </div>
                                                </div>

                                            <?php
                                            } else {
                                            ?>
                                                <div class="col-12">
                                                    <div class="row p-2">

                                                        <div class="col-2 text-center mt-2 mb-2">
                                                            <img src="" style="height: 50px;">
                                                        </div>

                                                        <div class="col-6 mt-3 mb-3">
                                                            <span></span>
                                                        </div>

                                                        <div class="col-2 text-center mt-3 mb-3">
                                                            <span></span>
                                                        </div>

                                                        <div class="col-2 text-center mt-3 mb-3">
                                                            <span></span>
                                                        </div>

                                                    </div>
                                                </div>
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

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>