<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Update Products | mobile</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/logo.png" />
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <?php

            session_start();

            require "connection.php";

            if (isset($_SESSION["a"])) {
                if (isset($_SESSION["p"])) {

                    $product = $_SESSION["p"];
            ?>
                    <div class="col-12">
                        <div class="row">

                            <div class="col-12 bg-light shadow">
                                <div class="row">

                                    <div class="col-1 mt-2 mb-2">
                                        <img src="resources/logo.png" style="height: 75px;">
                                    </div>

                                    <?php

                                    if (isset($_SESSION["a"])) {

                                        $profile_image_rs = Database::search("SELECT * FROM `profile_images` WHERE `user_email`='" . $_SESSION["a"]["email"] . "'");
                                        $profile_image_num = $profile_image_rs->num_rows;
                                        $profile_image_data = $profile_image_rs->fetch_assoc();

                                        if ($profile_image_num == 1) {

                                    ?>
                                            <div class="offset-5 offset-lg-8 col-1 text-end mt-4 mt-lg-3">
                                                <img src="<?php echo ($profile_image_data["path"]) ?>" width="50px" height="50px" class="rounded-circle" />
                                            </div>
                                        <?php

                                        } else {

                                        ?>
                                            <div class="offset-5 offset-lg-8 col-1 text-end mt-4 mt-lg-3">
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

                                            <div class="col-12 text-center mt-3 mb-3 mt-lg-0">
                                                <h2 class="fw-bold"><i class="bi bi-arrow-repeat fs-2"></i> Update Products</h2>
                                            </div>

                                            <div class="offset-lg-3 col-12 col-lg-6 bg-light rounded border shadow p-3 mb-5">
                                                <div class="row">

                                                    <div class="col-6">
                                                        <div class="row">

                                                            <div class="col-12">
                                                                <label class="form-label fs-4 fw-bold">Brand</label>
                                                            </div>

                                                            <div class="col-12">
                                                                <select class="form-select text-center" id="brand" disabled>
                                                                    <?php

                                                                    $brand_rs = Database::search("SELECT * FROM `brand` WHERE `id`='" . $product["brand_id"] . "'");
                                                                    $brand_data = $brand_rs->fetch_assoc();

                                                                    ?>
                                                                    <option><?php echo ($brand_data["name"]); ?></option>
                                                                </select>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-6">
                                                        <div class="row">

                                                            <div class="col-12">
                                                                <label class="form-label fs-4 fw-bold">Model</label>
                                                            </div>

                                                            <div class="col-12">
                                                                <select class="form-select text-center" id="model" disabled>
                                                                    <?php

                                                                    $model_rs = Database::search("SELECT * FROM `model` WHERE `id`='" . $product["model_id"] . "'");
                                                                    $model_data = $model_rs->fetch_assoc();

                                                                    ?>
                                                                    <option><?php echo ($model_data["name"]); ?></option>
                                                                </select>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-1">
                                                        <div class="row">

                                                            <div class="col-12">
                                                                <label class="form-label fs-4 fw-bold">Title</label>
                                                            </div>

                                                            <div class="col-12">
                                                                <input type="text" class="form-control" id="title" value="<?php echo ($product["title"]); ?>" />
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-6 mt-1">
                                                        <div class="row">

                                                            <div class="col-12">
                                                                <label class="form-label fs-4 fw-bold">Colour</label>
                                                            </div>

                                                            <div class="col-12">
                                                                <select class="form-select text-center" id="colour" disabled>
                                                                    <?php

                                                                    $colour_rs = Database::search("SELECT * FROM `colour` WHERE `id`='" . $product["colour_id"] . "'");
                                                                    $colour_data = $colour_rs->fetch_assoc();

                                                                    ?>
                                                                    <option><?php echo ($colour_data["colour"]); ?></option>
                                                                </select>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-6 mt-1">
                                                        <div class="row">

                                                            <div class="col-12">
                                                                <label class="form-label fs-4 fw-bold">Condition</label>
                                                            </div>
                                                            <?php

                                                            if ($product["condition_id"] == 1) {
                                                            ?>
                                                                <div class="col-12">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="radio" id="brandNew" disabled checked>
                                                                        <label class="form-check-label" for="brandNew">Brand New</label>
                                                                    </div>
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="radio" id="used" disabled>
                                                                        <label class="form-check-label" for="used">Used</label>
                                                                    </div>
                                                                </div>
                                                            <?php
                                                            } else {
                                                            ?>
                                                                <div class="col-12">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="radio" id="brandNew" disabled>
                                                                        <label class="form-check-label" for="brandNew">Brand New</label>
                                                                    </div>
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="radio" id="used" disabled checked>
                                                                        <label class="form-check-label" for="used">Used</label>
                                                                    </div>
                                                                </div>
                                                            <?php
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>

                                                    <div class="col-6 mt-1">
                                                        <div class="row">

                                                            <div class="col-12">
                                                                <label class="form-label fs-4 fw-bold">Price</label>
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="input-group">
                                                                    <span class="input-group-text">Rs.</span>
                                                                    <input type="text" class="form-control" id="price" value="<?php echo ($product["price"]); ?>" disabled />
                                                                    <span class="input-group-text">.00</span>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-6 mt-1">
                                                        <div class="row">

                                                            <div class="col-12">
                                                                <label class="form-label fs-4 fw-bold">Delivery Fee</label>
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="input-group">
                                                                    <span class="input-group-text">Rs.</span>
                                                                    <input type="text" class="form-control" id="deliveryFee" value="<?php echo ($product["delivery_fee"]); ?>" />
                                                                    <span class="input-group-text">.00</span>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-6 mt-1">
                                                        <div class="row">

                                                            <div class="col-12">
                                                                <label class="form-label fs-4 fw-bold">Quantity</label>
                                                            </div>

                                                            <div class="col-12">
                                                                <input type="number" class="form-control" value="<?php echo ($product["qty"]); ?>" min="0" id="qty" />
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-1">
                                                        <div class="row">

                                                            <div class="col-12">
                                                                <label class="form-label fs-4 fw-bold">Description</label>
                                                            </div>

                                                            <div class="col-12">
                                                                <textarea cols="30" rows="10" class="form-control" id="description"><?php echo ($product["description"]); ?></textarea>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-1">
                                                        <div class="row">

                                                            <div class="col-12">
                                                                <label class="form-label fs-4 fw-bold">Images</label>
                                                            </div>

                                                            <div class="col-12">
                                                                <div class="input-group">
                                                                    <input type="file" class="form-control" id="fileChooser" multiple onclick="addProductImage();" />
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-12 d-grid mt-3 mb-3">
                                                        <button class="btn btn-warning fw-bold" onclick="updateProduct();"><i class="bi bi-arrow-repeat fs-5"></i> Update</button>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>

            <?php

                } else {
                    header("Location:manageProducts.php");
                }
            } else {
                header("Location:adminPanel.php");
            }

            ?>

        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>