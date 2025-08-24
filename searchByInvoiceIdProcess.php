<?php

require "connection.php";

if (isset($_GET["invoice_id"])) {

    $invoice_id = $_GET["invoice_id"];

    $invoice_rs = Database::search("SELECT * FROM `invoice` WHERE `id`='" . $invoice_id . "'");
    $invoice_num = $invoice_rs->num_rows;

    if ($invoice_num == 1) {

        $invoice_data = $invoice_rs->fetch_assoc();

?>
        <div class="row">
            <?php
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
<?php

    } else {
        echo ("Invalid Invoice ID");
    }

?>