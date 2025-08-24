<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />
</head>

<body>

    <div class="col-12 bg-light border shadow">
        <div class="row">

            <div class="col-1 mt-2 mb-2">
                <img src="resources/logo.png" style="height: 75px;">
            </div>

            <div class="offset-4 offset-lg-5 col-1 mt-4 mt-lg-1 text-center">
                <a href="index.php" class="text-decoration-none text-black"><i class="bi bi-house fs-3"></i></a>
                <a href="index.php" class="text-decoration-none text-black d-none d-lg-block fw-bold">Home</a>
            </div>

            <div class="col-1 mt-4 mt-lg-1 text-center">
                <a href="myProfile.php" class="text-decoration-none text-black"><i class="bi bi-person-circle fs-3"></i></a>
                <a href="myProfile.php" class="text-decoration-none text-black d-none d-lg-block fw-bold">My Profile</a>
            </div>

            <!-- <div class="col-1 mt-4 mt-lg-1 text-center">
                <a href="myProducts.php" class="text-decoration-none text-black"><i class="bi bi-phone fs-3"></i></a>
                <a href="myProducts.php" class="text-decoration-none text-black d-none d-lg-block fw-bold">My Products</a>
            </div> -->

            <div class="col-1 mt-4 mt-lg-1 text-center">
                <a href="watchlist.php" class="text-decoration-none text-black"><i class="bi bi-heart fs-3"></i></a>
                <a href="watchlist.php" class="text-decoration-none text-black d-none d-lg-block fw-bold">Watchlist</a>
            </div>

            <div class="col-1 mt-4 mt-lg-1 text-center">
                <a href="cart.php" class="text-decoration-none text-black"><i class="bi bi-cart fs-3"></i></a>
                <a href="cart.php" class="text-decoration-none text-black d-none d-lg-block fw-bold">Cart</a>
            </div>

            <div class="col-1 mt-4 mt-lg-1 text-center">
                <a href="purchaseHistory.php" class="text-decoration-none text-black"><i class="bi bi-clock-history fs-3"></i></a>
                <a href="purchaseHistory.php" class="text-decoration-none text-black d-none d-lg-block fw-bold">Purchase History</a>
            </div>

            <!-- <div class="col-1 mt-4 mt-lg-1 text-center">
                <a href="chat.php" class="text-decoration-none text-black"><i class="bi bi-chat-dots fs-3"></i></a>
                <a href="chat.php" class="text-decoration-none text-black d-none d-lg-block fw-bold">Chat</a>
            </div> -->

            <?php
            session_start();

            if (isset($_SESSION["u"])) {
            ?>
                <div class="col-1 mt-4 mt-lg-1 text-center" onclick="signOut();">
                    <a href="#" class="text-decoration-none text-black"><i class="bi bi-box-arrow-right fs-3"></i></a>
                    <a href="#" class="text-decoration-none text-black d-none d-lg-block fw-bold">Sign Out</a>
                </div>
            <?php

            } else {
            ?>
                <div class="col-2 col-lg-1 mt-4">
                    <a href="signIn.php" class="text-decoration-none text-black fw-bold">Sign In</a><br/>
                    <a href="signUp.php" class="text-decoration-none text-black fw-bold">Register</a>
                </div>
            <?php
            }
            ?>

        </div>
    </div>

    <script src="script.js"></script>
</body>

</html>