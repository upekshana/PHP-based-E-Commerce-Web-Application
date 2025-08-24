<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | mobile</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/logo.png" />
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <?php include "header.php"; ?>

            <div class="col-12 mt-5 mb-5" id="myProfile">
                <div class="row">

                    <div class="col-12 mb-3">
                        <h2 class="fw-bold text-center">My Profile</h2>
                    </div>

                    <?php

                    require "connection.php";

                    if (isset($_SESSION["u"])) {

                        $email = $_SESSION["u"]["email"];

                        $user_rs = Database::search("SELECT * FROM `user` INNER JOIN `gender` ON gender.id=user.gender_id WHERE `email`='" . $email . "'");
                        $user_data = $user_rs->fetch_assoc();

                        $img_rs = Database::search("SELECT * FROM `profile_images` WHERE `user_email`='" . $email . "'");
                        $img_data = $img_rs->fetch_assoc();

                        $address_rs = Database::search("SELECT * FROM `user_has_address` INNER JOIN `city` ON
                        user_has_address.city_id=city.id INNER JOIN `district` ON
                        city.district_id=district.id INNER JOIN `province` ON
                        district.province_id=province.id WHERE `user_email`='" . $email . "'");
                    ?>
                        <div class="offset-lg-1 col-lg-3 mb-5">
                            <div class="d-flex flex-column align-items-center text-center bg-light border rounded shadow p-3">
                                <?php
                                if (empty($img_data["path"])) {
                                ?>
                                    <img src="resources/profile_images/user.svg" class="mt-5" style="width: 150px;" id="img" />
                                <?php
                                } else {
                                ?>
                                    <img src="<?php echo ($img_data["path"]); ?>" class="mt-5" style="width: 150px;" id="img" />
                                <?php
                                }
                                if (empty($user_data["fname"]) && empty($user_data["lname"]) && empty($user_data["email"])) {
                                ?>
                                    <span class="fw-bold">----- -----</span>
                                    <span class="fw-bold text-black-50">-----</span>
                                <?php
                                } else {
                                ?>
                                    <span class="fw-bold"><?php echo ($user_data["fname"] . " " . $user_data["lname"]); ?></span>
                                    <span class="fw-bold text-black-50"><?php echo ($user_data["email"]); ?></span>
                                <?php
                                }
                                ?>

                                <input type="file" class="d-none" id="file" accept="image/*">
                                <label for="file" class="btn btn-warning fw-bold mt-5" onclick="updateImg();"><i class="bi bi-arrow-repeat fs-5"></i> Update Profile Image</label>
                            </div>
                        </div>

                        <div class="col-lg-7">
                            <div class="p-3 py-4 bg-light border rounded shadow">

                                <div class="d-flex">
                                    <h4 class="fw-bold">Profile Details</h4>
                                </div>

                                <div class="row mt-4">
                                    <?php

                                    if (empty($user_data["fname"])) {
                                    ?>
                                        <div class="col-6">
                                            <label class="form-lable">First Name</label>
                                            <input type="text" class="form-control" id="fname" />
                                        </div>
                                    <?php
                                    } else {
                                    ?>
                                        <div class="col-6">
                                            <label class="form-lable">First Name</label>
                                            <input type="text" class="form-control" id="fname" value="<?php echo ($user_data["fname"]); ?>" />
                                        </div>
                                    <?php
                                    }

                                    if (empty($user_data["lname"])) {
                                    ?>
                                        <div class="col-6">
                                            <label class="form-lable">Last Name</label>
                                            <input type="text" class="form-control" id="lname" />
                                        </div>
                                    <?php
                                    } else {
                                    ?>
                                        <div class="col-6">
                                            <label class="form-lable">Last Name</label>
                                            <input type="text" class="form-control" id="lname" value="<?php echo ($user_data["lname"]); ?>" />
                                        </div>
                                    <?php
                                    }

                                    if (empty($user_data["mobile"])) {
                                    ?>
                                        <div class="col-6">
                                            <label class="form-lable">Mobile</label>
                                            <input type="text" class="form-control" id="mobile" />
                                        </div>
                                    <?php
                                    } else {
                                    ?>
                                        <div class="col-6">
                                            <label class="form-lable">Mobile</label>
                                            <input type="text" class="form-control" id="mobile" value="<?php echo ($user_data["mobile"]); ?>" />
                                        </div>
                                    <?php
                                    }

                                    if (empty($user_data["password"])) {
                                    ?>
                                        <div class="col-6">
                                            <label class="form-lable">Password</label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" id="password" />
                                                <span class="input-group-text btn btn-outline-secondary" onclick="viewPassword();">
                                                    <i class="bi bi-eye-slash-fill" id="icon"></i>
                                                </span>
                                            </div>
                                        </div>
                                    <?php
                                    } else {
                                    ?>
                                        <div class="col-6">
                                            <label class="form-lable">Password</label>
                                            <div class="input-group">
                                                <input type="password" class="form-control" id="password" disabled value="<?php echo ($user_data["password"]); ?>" />
                                                <span class="input-group-text btn btn-outline-secondary" onclick="viewPassword();">
                                                    <i class="bi bi-eye-slash-fill" id="icon"></i>
                                                </span>
                                            </div>
                                        </div>
                                    <?php
                                    }

                                    if (empty($user_data["email"])) {
                                    ?>
                                        <div class="col-12 col-lg-6">
                                            <label class="form-lable">Email</label>
                                            <input type="email" class="form-control" id="email" />
                                        </div>
                                    <?php
                                    } else {
                                    ?>
                                        <div class="col-12 col-lg-6">
                                            <label class="form-lable">Email</label>
                                            <input type="email" class="form-control" id="email" disabled value="<?php echo ($user_data["email"]); ?>" />
                                        </div>
                                    <?php
                                    }

                                    if (empty($user_data["joined_date"])) {
                                    ?>
                                        <div class="col-12 col-lg-6">
                                            <label class="form-lable">Registered Date</label>
                                            <input type="text" class="form-control" />
                                        </div>
                                    <?php
                                    } else {
                                    ?>
                                        <div class="col-12 col-lg-6">
                                            <label class="form-lable">Registered Date</label>
                                            <input type="text" class="form-control" disabled value="<?php echo ($user_data["joined_date"]); ?>" />
                                        </div>
                                    <?php
                                    }

                                    if (!empty($address_data["line1"])) {

                                    ?>

                                        <div class="col-12 col-lg-6">
                                            <label class="form-lable">Address Line 01</label>
                                            <input type="text" class="form-control" value="<?php echo ($address_data["line1"]); ?>" id="line1" />
                                        </div>

                                    <?php

                                    } else {

                                    ?>

                                        <div class="col-12 col-lg-6">
                                            <label class="form-lable">Address Line 01</label>
                                            <input type="text" class="form-control" id="line1" />
                                        </div>

                                    <?php

                                    }

                                    if (!empty($address_data["line2"])) {

                                    ?>

                                        <div class="col-12 col-lg-6">
                                            <label class="form-lable">Address Line 02</label>
                                            <input type="text" class="form-control" value="<?php echo ($address_data["line2"]); ?>" id="line2" />
                                        </div>

                                    <?php

                                    } else {

                                    ?>

                                        <div class="col-12 col-lg-6">
                                            <label class="form-lable">Address Line 02</label>
                                            <input type="text" class="form-control" id="line2" />
                                        </div>

                                    <?php

                                    }

                                    $province_rs = Database::search("SELECT * FROM `province`");
                                    $district_rs = Database::search("SELECT * FROM `district`");
                                    $city_rs = Database::search("SELECT * FROM `city`");

                                    ?>

                                    <div class="col-6">
                                        <label class="form-lable">Province</label>
                                        <select class="form-select" id="province">
                                            <option value="0">Select Province</option>
                                            <?php
                                            $province_num = $province_rs->num_rows;
                                            for ($x = 0; $x < $province_num; $x++) {
                                                $province_data = $province_rs->fetch_assoc();
                                            ?><option value="<?php echo ($province_data["id"]); ?>" <?php
                                                                                                if (!empty($address_data["province_id"])) {
                                                                                                    if ($province_data["id"] == $address_data["province_id"]) {
                                                                                                ?>selected<?php
                                                                                                        }
                                                                                                    }
                                                                                                            ?>><?php echo ($province_data["province"]); ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="col-6">
                                        <label class="form-lable">District</label>
                                        <select class="form-select" id="district">
                                            <option value="0">Select District</option>
                                            <?php
                                            $district_num = $district_rs->num_rows;
                                            for ($x = 0; $x < $district_num; $x++) {
                                                $district_data = $district_rs->fetch_assoc();
                                            ?><option value="<?php echo ($district_data["id"]); ?>" <?php
                                                                                                if (!empty($address_data["district_id"])) {
                                                                                                    if ($district_data["id"] == $address_data["district_id"]) {
                                                                                                ?>selected<?php
                                                                                                        }
                                                                                                    }
                                                                                                            ?>><?php echo ($district_data["district"]); ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="col-6">
                                        <label class="form-lable">City</label>
                                        <select class="form-select" id="city">
                                            <option value="0">Select City</option>
                                            <?php
                                            $city_num = $city_rs->num_rows;
                                            for ($x = 0; $x < $city_num; $x++) {
                                                $city_data = $city_rs->fetch_assoc();
                                            ?><option value="<?php echo ($city_data["id"]); ?>" <?php
                                                                                            if (!empty($address_data["city_id"])) {
                                                                                                if ($city_data["id"] == $address_data["city_id"]) {
                                                                                            ?>selected<?php
                                                                                                    }
                                                                                                }
                                                                                                        ?>><?php echo ($city_data["city"]); ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <?php

                                    if (!empty($address_data["postal_code"])) {

                                    ?>

                                        <div class="col-6">
                                            <label class="form-lable">Postal Code</label>
                                            <input type="text" class="form-control" value="<?php echo ($address_data["postal_code"]); ?>" id="pcode" />
                                        </div>

                                    <?php

                                    } else {

                                    ?>

                                        <div class="col-6">
                                            <label class="form-lable">Postal Code</label>
                                            <input type="text" class="form-control" id="pcode" />
                                        </div>

                                    <?php

                                    }

                                    if (!empty($user_data["gender"])) {
                                    ?>
                                        <div class="col-6">
                                            <label class="form-lable">Gender</label>
                                            <input type="text" class="form-control" disabled value="<?php echo ($user_data["gender"]); ?>" />
                                        </div>
                                    <?php
                                    } else {
                                    ?>
                                        <div class="col-6">
                                            <label class="form-lable">Gender</label>
                                            <select class="form-select" id="gender">
                                                <?php

                                                $gender_rs = Database::search("SELECT * FROM `gender`");
                                                $gender_num = $gender_rs->num_rows;

                                                for ($x = 0; $x < $gender_num; $x++) {
                                                    $gender_data = $gender_rs->fetch_assoc();
                                                ?>
                                                    <option value="<?php echo ($gender_data["id"]); ?>"><?php echo ($gender_data["gender"]); ?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    <?php
                                    }
                                    ?>

                                    <div class="col-6 d-grid mt-3">
                                        <button class="btn btn-warning fw-bold" onclick="updateProfile();"><i class="bi bi-arrow-repeat fs-5"></i> Update My Profile</button>
                                    </div>

                                </div>

                            </div>
                        </div>
                    <?php
                    } else {
                        header("Location:index.php");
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