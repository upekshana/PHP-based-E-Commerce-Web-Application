<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign In | mobile</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resources/logo.png" />
</head>

<body style="background-image: linear-gradient(45deg,white,dodgerblue);">

    <div class="container-fluid vh-100 d-flex justify-content-center">
        <div class="row align-content-center">

            <div class="col-12 text-end">
                <a class="fs-5 fw-bold text-black text-decoration-none" href="adminSignIn.php">Admin Sign In</a>
            </div>

            <div class="col-12">
                <div class="row">
                    <div class="col-12 logo"></div>
                </div>
            </div>

            <div class="col-12 p-5">
                <div class="row">

                    <div class="col-6 d-none d-lg-block signInbackground"></div>
                    <div class="col-12 col-lg-6">
                        <div class="row g-2">
                            <div class="col-12">
                                <p class="title">Sign In</p>
                            </div>
                            <?php

                            $email = "";
                            $password = "";

                            if (isset($_COOKIE["email"])) {
                                $email = $_COOKIE["email"];
                            }
                            if (isset($_COOKIE["password"])) {
                                $password = $_COOKIE["password"];
                            }

                            ?>
                            <div class="col-12">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" value="<?php echo ($email); ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Password</label>
                                <div class="input-group mb-3">
                                    <input type="password" class="form-control" id="password" value="<?php echo ($password); ?>">
                                    <button class="btn btn-secondary" type="button" onclick="viewPassword();"><i class="bi bi-eye-slash-fill" id="icon"></i></button>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="rememberMe">
                                    <label class="form-check-label">Remember Me</label>
                                </div>
                            </div>
                            <div class="col-6 text-end">
                                <a href="#" class="link-dark" onclick="forgotPassword();">Forgot Password?</a>
                            </div>
                            <div class="col-12 col-lg-6 d-grid">
                                <button class="btn btn-success" onclick="signIn();">Sign In</button>
                            </div>
                            <div class="col-12 col-lg-6 d-grid">
                                <button class="btn btn-danger" onclick="window.location = 'signUp.php';">New user? Create an account</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- modal -->

            <div class="modal fade" id="forgotPasswordModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Reset Password</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">

                                <div class="col-6">
                                    <label class="form-label">Enter a new password</label>
                                    <div class="input-group mb-3">
                                        <input type="password" class="form-control" id="newPassword" />
                                        <button class="btn btn-outline-secondary" type="button" onclick="viewNewPassword();"><i class="bi bi-eye-slash-fill" id="icon1"></i></button>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <label class="form-label">Confirm your new password</label>
                                    <div class="input-group mb-3">
                                        <input type="password" class="form-control" id="confirmPassword" />
                                        <button class="btn btn-outline-secondary" type="button" onclick="viewConfirmPassword();"><i class="bi bi-eye-slash-fill" id="icon2"></i></button>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Enter your verification code</label>
                                    <input type="text" class="form-control" id="verificationCode" />
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" onclick="resetPassword();">Reset</button>
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- modal -->


            <div class="col-12 fixed-bottom text-center">
                <p>Copyright &copy; 2023 mobile.lk | All Rights Reserved</p>
            </div>

        </div>
    </div>

    <script src="bootstrap.js"></script>
    <script src="script.js"></script>
</body>

</html>