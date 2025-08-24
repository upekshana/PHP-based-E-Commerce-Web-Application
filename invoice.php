<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Invoice | mobile</title>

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

            require "connection.php";

            if (isset($_SESSION["u"])) {
                $email = $_SESSION["u"]["email"];
                $orderId = $_GET["orderId"];
            ?>
                <div class="col-12 btn-toolbar justify-content-end mt-3">
                    <button class="btn btn-warning fw-bold" onclick="printInvoice();"><i class="bi bi-printer"></i> Print</button>
                </div>

                <div class="col-12">
                    <hr />
                </div>

                <div class="col-12" id="page">
                    <div class="row">

                        <div class="col-8">
                            <div class="row">
                                <div class="col-12">
                                    <span class="fs-2 fw-bold">mobile</span>
                                </div>
                                <div class="col-12">
                                    <span>1st Floor, KCC, Dalada Street, Kandy, Sri Lanka</span><br />
                                    <span>+94 77 600 3308 / +94 71 272 9250</span><br />
                                    <span>mobile.lk@gmail.com</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-4 text-end mt-4">
                            <img src="resources/logo.png" style="height: 75px;">
                        </div>

                        <div class="col-12 mt-2">
                            <hr />
                        </div>

                        <div class="col-12 mb-4">
                            <div class="row">

                                <?php

                                $invoice_rs = Database::search("SELECT * FROM `invoice` WHERE `order_id`='" . $orderId . "'");
                                $invoice_data = $invoice_rs->fetch_assoc();

                                ?>

                                <div class="col-12">
                                    <span class="fs-2 fw-bold">INVOICE <?php echo $invoice_data["id"]; ?></span><br />
                                    <span class="fw-bold">Date & Time of Invoice : </span><br />
                                    <span><?php echo $invoice_data["date"]; ?></span>
                                </div>

                                <div class="col-12 mt-3">
                                    <span class="fs-5 fw-bold">INVOICE TO :</span><br />

                                    <?php

                                    $address_rs = Database::search("SELECT * FROM `user_has_address` WHERE `user_email`='" . $email . "'");
                                    $address_data = $address_rs->fetch_assoc();

                                    ?>

                                    <span class="fs-4"><?php echo ($_SESSION["u"]["fname"] . " " . $_SESSION["u"]["lname"]); ?></span><br />
                                    <span><?php echo ($address_data["line1"] . ", " . $address_data["line2"]); ?></span><br />
                                    <span><?php echo ($email); ?></span>
                                </div>

                            </div>
                        </div>

                        <div class="offset-lg-1 col-12 col-lg-10 mb-3">
                            <div class="row">

                                <div class="col-12 bg-light rounded border">
                                    <div class="row">

                                        <div class="col-2 text-center mt-2 mb-2">
                                            <span class="fw-bold">ORDER ID</span>
                                        </div>

                                        <div class="col-4 text-center mt-2 mb-2">
                                            <span class="fw-bold">PRODUCT</span>
                                        </div>

                                        <div class="col-2 text-center mt-2 mb-2">
                                            <span class="fw-bold">UNIT PRICE</span>
                                        </div>

                                        <div class="col-2 text-center mt-2 mb-2">
                                            <span class="fw-bold">QUANTITY</span>
                                        </div>

                                        <div class="col-2 text-center mt-2 mb-2">
                                            <span class="fw-bold">PRICE</span>
                                        </div>

                                    </div>
                                </div>

                                <?php

                                $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $invoice_data["product_id"] . "'");
                                $product_data = $product_rs->fetch_assoc();

                                ?>

                                <div class="col-12">
                                    <div class="row">

                                        <div class="col-2 text-center mt-2 mb-2">
                                            <span><?php echo ($orderId); ?></span>
                                        </div>

                                        <div class="col-4 text-center mt-2 mb-2">
                                            <span><?php echo ($product_data["title"]); ?></span>
                                        </div>

                                        <div class="col-2 text-center mt-2 mb-2">
                                            <span>Rs. <?php echo ($product_data["price"]); ?></span>
                                        </div>

                                        <div class="col-2 text-center mt-2 mb-2">
                                            <span><?php echo $invoice_data["qty"]; ?></span>
                                        </div>

                                        <div class="col-2 text-center mt-2 mb-2">
                                            <span>Rs. <?php echo ($product_data["price"] * $invoice_data["qty"]); ?></span>
                                        </div>

                                    </div>
                                </div>

                                <hr />

                                <div class="offset-6 offset-lg-9 col-6 col-lg-3">
                                    <div class="row">

                                        <div class="col-6">
                                            <span class="fs-5 fw-bold">Subtotal</span>
                                        </div>

                                        <div class="col-6 text-end">
                                            <span>Rs. <?php echo ($product_data["price"] * $invoice_data["qty"]); ?></span>
                                        </div>

                                        <hr />

                                        <div class="col-7">
                                            <span class="fs-5 fw-bold">Delivery Fee</span>
                                        </div>

                                        <div class="col-5 text-end">
                                            <span>Rs. <?php echo $product_data["delivery_fee"]; ?></span>
                                        </div>

                                        <hr />

                                        <div class="col-6">
                                            <span class="fs-5 fw-bold">Total</span>
                                        </div>

                                        <div class="col-6 text-end">
                                            <span>Rs. <?php echo $invoice_data["total"]; ?></span>
                                        </div>

                                        <hr />

                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-12 text-center">
                            <span class="fs-2 fw-bold">Thank You !</span>
                        </div>

                        <div class="col-12">
                            <hr />
                        </div>

                        <div class="col-12 text-center mb-3">
                            <span class="fs-5">
                                The invoice was created on a computer and it is valid without the signature and seal.
                            </span>
                        </div>

                    </div>
                </div>

            <?php
            }
            ?>

            <?php include "footer.php"; ?>

        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>