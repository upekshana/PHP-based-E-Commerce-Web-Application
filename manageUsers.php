<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Users | mobile</title>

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
                                        <span class="fs-2 fw-bold"><i class="bi bi-person-circle fs-2"></i> Manage Users</span>
                                    </div>

                                    <div class="col-12 col-lg-11 mt-4 mb-5 mx-lg-5">
                                        <div class="row">

                                            <div class="col-12 bg-light border rounded">
                                                <div class="row">

                                                    <div class="col-3 col-lg-4 text-center mt-2 mb-2">
                                                        <span class="fw-bold">USER</span>
                                                    </div>

                                                    <div class="col-5 col-lg-3 text-center mt-2 mb-2">
                                                        <span class="fw-bold">EMAIL ADDRESS</span>
                                                    </div>

                                                    <div class="col-2 text-center mt-2 mb-2">
                                                        <span class="fw-bold">MOBILE NUMBER</span>
                                                    </div>

                                                    <div class="col-2 text-center mt-2 mb-2 d-none d-lg-block">
                                                        <span class="fw-bold">REGISTERED DATE & TIME</span>
                                                    </div>

                                                    <div class="col-2 col-lg-1"></div>

                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="row">
                                                    <?php
                                                    $user_rs = Database::search("SELECT * FROM `user`");
                                                    $user_num = $user_rs->num_rows;

                                                    for ($x = 0; $x < $user_num; $x++) {
                                                        $user_data = $user_rs->fetch_assoc();
                                                    ?>
                                                        <div class="col-3 col-lg-4">
                                                            <div class="row">
                                                                <?php

                                                                $profile_image_rs = Database::search("SELECT * FROM `profile_images` WHERE `user_email`='" . $user_data["email"] . "'");
                                                                $profile_image_data = $profile_image_rs->fetch_assoc();

                                                                ?>
                                                                <div class="col-12 col-lg-4 text-center mt-4 mb-2 mb-lg-4">
                                                                    <img src="<?php echo ($profile_image_data["path"]); ?>" style="height: 75px;">
                                                                </div>

                                                                <div class="col-12 col-lg-8 text-center text-lg-start mt-0 mb-3 mt-lg-5 mb-lg-5">
                                                                    <span><?php echo ($user_data["fname"] . " " . $user_data["lname"]); ?></span>
                                                                </div>

                                                            </div>
                                                        </div>

                                                        <div class="col-5 col-lg-3 text-center mt-5 mb-5">
                                                            <span><?php echo ($user_data["email"]); ?></span>
                                                        </div>

                                                        <div class="col-2 text-center mt-5 mb-5">
                                                            <span><?php echo ($user_data["mobile"]); ?></span>
                                                        </div>

                                                        <div class="col-2 text-center mt-5 mb-5 d-none d-lg-block">
                                                            <span><?php echo ($user_data["joined_date"]); ?></span>
                                                        </div>

                                                        <div class="col-2 col-lg-1 text-center mt-5 mb-5">
                                                            <?php
                                                            if ($user_data["status"] == 1) {
                                                            ?>
                                                                <button id="blockUser<?php echo ($user_data['email']); ?>" class="btn btn-outline-danger fw-bold" onclick="blockUser('<?php echo ($user_data['email']); ?>');">BLOCK</button>
                                                            <?php
                                                            } else {
                                                            ?>
                                                                <button id="blockUser<?php echo ($user_data['email']); ?>" class="btn btn-outline-primary fw-bold" onclick="blockUser('<?php echo ($user_data['email']); ?>');">UNBLOCK</button>
                                                            <?php
                                                            }
                                                            ?>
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

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>