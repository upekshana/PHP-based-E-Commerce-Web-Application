<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign Up | mobile</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/logo.png" />
</head>

<body style="background-image: linear-gradient(45deg,white,dodgerblue);">

    <div class="container-fluid vh-100 d-flex justify-content-center">
        <div class="row align-content-center">

            <div class="col-12">
                <div class="row">
                    <div class="col-12 logo"></div>
                </div>
            </div>

            <div class="col-12 p-5">
                <div class="row">

                    <div class="col-6 d-none d-lg-block signUpbackground"></div>
                    <div class="col-12 col-lg-6">
                        <div class="row g-2">
                            <div class="col-12">
                                <p class="title">Create an account</p>
                            </div>
                            <div class="col-6">
                                <label class="form-lable">First Name</label>
                                <input type="text" class="form-control" id="fname" />
                            </div>
                            <div class="col-6">
                                <label class="form-lable">Last Name</label>
                                <input type="text" class="form-control" id="lname" />
                            </div>
                            <div class="col-12">
                                <label class="form-lable">Email Address</label>
                                <input type="email" class="form-control" id="email" />
                            </div>
                            <div class="col-12">
                                <label class="form-lable">Password</label>
                                <div class="input-group mb-3">
                                    <input type="password" class="form-control" id="password">
                                    <button class="btn btn-secondary" type="button" onclick="viewPassword();"><i class="bi bi-eye-slash-fill" id="icon"></i></button>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-lable">Mobile Number</label>
                                <input type="text" class="form-control" id="mobile" />
                            </div>
                            <div class="col-6">
                                <label class="form-lable">Gender</label>
                                <select class="form-select" id="gender">
                                    <?php

                                    require "connection.php";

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
                            <div class="col-12 col-lg-6 d-grid">
                                <button class="btn btn-success" onclick="signUp();">Sign Up</button>
                            </div>
                            <div class="col-12 col-lg-6 d-grid">
                                <button class="btn btn-danger" onclick="window.location = 'signIn.php';">Already have an account? Sign In</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-12 fixed-bottom text-center">
                <p>Copyright &copy; 2023 mobile.lk | All Rights Reserved</p>
            </div>

        </div>
    </div>

    <script src="bootstrap.js"></script>
    <script src="script.js"></script>
</body>

</html>