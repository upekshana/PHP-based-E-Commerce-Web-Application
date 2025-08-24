<?php

session_start();

require "connection.php";

$text = $_POST["text"];
$brand = $_POST["brand"];
$model = $_POST["model"];
$colour = $_POST["colour"];
$condition = $_POST["condition"];
$priceFrom = $_POST["priceFrom"];
$priceTo = $_POST["priceTo"];
$price = $_POST["price"];
$qty = $_POST["qty"];

$query = "SELECT * FROM `product`";
$status = 0;

if (!empty($text)) {
    $query .= " WHERE `title` LIKE '%" . $text . "%'";
    $status = 1;
}

if ($brand != 0 && $model == 0) {
    if ($status == 0) {
        $query .= " WHERE `brand_id`='" . $brand . "'";
        $status = 1;
    } else if ($status != 0) {
        $query .= " AND `brand_id`='" . $brand . "'";
    }
}

if ($brand == 0 && $model != 0) {
    if ($status == 0) {
        $query .= " WHERE `model_id`='" . $model . "'";
        $status = 1;
    } else if ($status != 0) {
        $query .= " AND `model_id`='" . $model . "'";
    }
}

if ($brand != 0 && $model != 0) {
    if ($status == 0) {
        $query .= " WHERE `brand_id`='" . $brand . "' AND `model_id`='" . $model . "'";
        $status = 1;
    } else if ($status != 0) {
        $query .= " AND `brand_id`='" . $brand . "' AND `model_id`='" . $model . "'";
    }
}

if ($status == 0 && $colour != 0) {
    $query .= " WHERE `colour_id`='" . $colour . "'";
    $status = 1;
} else if ($status != 0 && $colour != 0) {
    $query .= " AND `colour_id`='" . $colour . "'";
}

if ($status == 0 && $condition != 0) {
    $query .= " WHERE `condition_id`='" . $condition . "'";
    $status = 1;
} else if ($status != 0 && $condition != 0) {
    $query .= " AND `condition_id`='" . $condition . "'";
}

if (!empty($priceFrom) && empty($priceTo)) {
    if ($status == 0) {
        $query .= " WHERE `price` >= '" . $priceFrom . "'";
        $status = 1;
    } else if ($status != 0) {
        $query .= " AND `price` >= '" . $priceFrom . "'";
    }
} else if (empty($priceFrom) && !empty($priceTo)) {
    if ($status == 0) {
        $query .= " WHERE `price` <= '" . $priceTo . "'";
        $status = 1;
    } else if ($status != 0) {
        $query .= " AND `price` <= '" . $priceTo . "'";
    }
} else if (!empty($priceFrom) && !empty($priceTo)) {
    if ($status == 0) {
        $query .= " WHERE `price` BETWEEN '" . $priceFrom . "' AND '" . $priceTo . "'";
        $status = 1;
    } else if ($status != 0) {
        $query .= " AND `price` BETWEEN '" . $priceFrom . "' AND '" . $priceTo . "'";
    }
}

if ($price != 0 && $qty == 0) {
    if ($price == 1) {
        $query .= " ORDER BY `price` DESC";
    } else if ($price == 2) {
        $query .= " ORDER BY `price` ASC";
    }
} else if ($price == 0 && $qty != 0) {
    if ($qty == 1) {
        $query .= " ORDER BY `qty` DESC";
    } else if ($qty == 2) {
        $query .= " ORDER BY `qty` ASC";
    }
}
?>

<div class="row p-3">

    <div class="col-12 col-lg-2 bg-light rounded border shadow">
        <div class="row">

            <div class="col-12 text-center mt-3">
                <label class="form-label fw-bold fs-3">Advanced Search</label>
            </div>

            <div class="col-12">
                <input type="text" placeholder="Enter a key word..." class="form-control" id="text" />
            </div>

            <div class="col-12 mt-3">
                <select class="form-select" id="brand">
                    <option value="0">Select Brand</option>
                    <?php
                    $brand_rs = Database::search("SELECT * FROM `brand`");
                    $brand_num = $brand_rs->num_rows;

                    for ($x = 0; $x < $brand_num; $x++) {
                        $brand_data = $brand_rs->fetch_assoc();
                    ?>
                        <option value="<?php echo ($brand_data["id"]); ?>"><?php echo ($brand_data["name"]); ?></option>
                    <?php
                    }
                    ?>
                </select>
            </div>

            <div class="col-12 mt-2">
                <select class="form-select" id="model">
                    <option value="0">Select Model</option>
                    <?php
                    $model_rs = Database::search("SELECT * FROM `model`");
                    $model_num = $model_rs->num_rows;

                    for ($x = 0; $x < $model_num; $x++) {
                        $model_data = $model_rs->fetch_assoc();
                    ?>
                        <option value="<?php echo ($model_data["id"]); ?>"><?php echo ($model_data["name"]); ?></option>
                    <?php
                    }
                    ?>
                </select>
            </div>

            <div class="col-12 mt-2">
                <select class="form-select" id="colour">
                    <option value="0">Select Colour</option>
                    <?php
                    $colour_rs = Database::search("SELECT * FROM `colour`");
                    $colour_num = $colour_rs->num_rows;

                    for ($x = 0; $x < $colour_num; $x++) {
                        $colour_data = $colour_rs->fetch_assoc();
                    ?>
                        <option value="<?php echo ($colour_data["id"]); ?>"><?php echo ($colour_data["colour"]); ?></option>
                    <?php
                    }
                    ?>
                </select>
            </div>

            <div class="col-12 mt-2">
                <label class="form-label fw-bold">Select Condition</label>
            </div>

            <div class="col-6">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="radio1" id="brandnew">
                    <label class="form-check-label" for="brandnew">
                        Brandnew
                    </label>
                </div>
            </div>

            <div class="col-6">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="radio1" id="used">
                    <label class="form-check-label" for="used">
                        Used
                    </label>
                </div>
            </div>

            <div class="col-12 mt-2">
                <input type="text" class="form-control" placeholder="Price From..." id="priceFrom">
            </div>

            <div class="col-12 mt-2">
                <input type="text" class="form-control" placeholder="Price To..." id="priceTo">
            </div>

            <div class="col-12 mt-3">
                <label class="form-label fs-5 fw-bold">Sort By</label>
            </div>

            <div class="col-12 mt-3">
                <label class="form-label fw-bold">Price</label>
            </div>

            <div class="col-6 col-lg-12">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="radio2" id="priceHigh">
                    <label class="form-check-label" for="priceHigh">
                        High to low
                    </label>
                </div>
            </div>

            <div class="col-6 col-lg-12">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="radio2" id="priceLow">
                    <label class="form-check-label" for="priceLow">
                        Low to high
                    </label>
                </div>
            </div>

            <div class="col-12 mt-3">
                <label class="form-label fw-bold">Quantity</label>
            </div>

            <div class="col-6 col-lg-12">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="radio3" id="qtyHigh">
                    <label class="form-check-label" for="qtyHigh">
                        High to low
                    </label>
                </div>
            </div>

            <div class="col-6 col-lg-12">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="radio3" id="qtyLow">
                    <label class="form-check-label" for="qtyLow">
                        Low to high
                    </label>
                </div>
            </div>

            <div class="col-12 text-center mt-3 mb-3">
                <div class="row g-2">
                    <div class="col-6 d-grid">
                        <button class="btn btn-outline-primary fw-bold" onclick="advancedSearch(0);"><i class="bi bi-search"></i> Search</button>
                    </div>
                    <div class="col-6 d-grid">
                        <button class="btn btn-outline-danger fw-bold" onclick="clearSearch();"><i class="bi bi-x-circle"></i> Clear</button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="col-lg-10 text-center mt-2 mb-2">
        <div class="row justify-content-center p-3">

            <?php

            if ("0" != ($_POST["page"])) {
                $pageno = $_POST["page"];
            } else {
                $pageno = 1;
            }

            $product_rs = Database::search($query);
            $product_num = $product_rs->num_rows;

            $results_per_page = 15;
            $number_of_pages = ceil($product_num / $results_per_page);

            $page_results = ($pageno - 1) * $results_per_page;
            $selected_rs =  Database::search($query . " LIMIT " . $results_per_page . " OFFSET " . $page_results . "");

            $selected_num = $selected_rs->num_rows;

            for ($x = 0; $x < $selected_num; $x++) {
                $selected_data = $selected_rs->fetch_assoc();

                if ($selected_data["qty"] > 0) {
            ?>
                    <div class="card col-6 col-lg-2 border-0">

                        <?php

                        $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $selected_data["id"] . "'");
                        $image_data = $image_rs->fetch_assoc();

                        ?>

                        <a href="<?php echo ("singleProductView.php?id=" . $selected_data["id"]); ?>"><img src="<?php echo ($image_data["path"]); ?>" class="card-img-top product" /></a>
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold"><?php echo ($selected_data["title"]); ?></h5>
                            <p class="card-text fs-4 fw-bold">Rs. <?php echo ($selected_data["price"]); ?>.00</p>

                            <?php

                            $watchlist_rs = Database::search("SELECT * FROM `watchlist` WHERE `product_id`='" . $selected_data["id"] . "'");
                            $watchlist_num = $watchlist_rs->num_rows;

                            if ($watchlist_num == 1) {
                            ?>
                                <button class="btn btn-light border">
                                    <i class="bi bi-heart fs-3"></i><i class="bi bi-check-lg"></i>
                                </button>
                            <?php
                            } else {
                            ?>
                                <button class="btn btn-light border fs-5" onclick='addToWatchlist(<?php echo ($selected_data["id"]); ?>)'>
                                    <i class="bi bi-heart fs-3"></i>+
                                </button>
                            <?php
                            }

                            $cart_rs = Database::search("SELECT * FROM `cart` WHERE `product_id`='" . $selected_data["id"] . "'");
                            $cart_num = $cart_rs->num_rows;

                            if ($cart_num == 1) {
                            ?>
                                <button class="btn btn-light border" onclick="addToCart(<?php echo ($selected_data['id']); ?>);">
                                    <i class="bi bi-cart-check fs-3"></i>
                                </button>
                            <?php
                            } else {
                            ?>
                                <button class="btn btn-light border" onclick="addToCart(<?php echo ($selected_data['id']); ?>);">
                                    <i class="bi bi-cart-plus fs-3"></i>
                                </button>
                            <?php
                            }
                            ?>

                        </div>
                    </div>
                <?php
                } else {
                ?>
                    <div class="card col-6 col-lg-2 border-0">

                        <?php

                        $image_rs = Database::search("SELECT * FROM `images` WHERE `product_id`='" . $selected_data["id"] . "'");
                        $image_data = $image_rs->fetch_assoc();

                        ?>
                        <h4><span class="badge bg-danger">OUT OF STOCK</span></h4>
                        <a href="<?php echo ("singleProductView.php?id=" . $selected_data["id"]); ?>"><img src="<?php echo ($image_data["path"]); ?>" class="card-img-top product" /></a>
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold"><?php echo ($selected_data["title"]); ?></h5>
                            <p class="card-text fs-4 fw-bold">Rs. <?php echo ($selected_data["price"]); ?>.00</p>

                            <?php

                            $watchlist_rs = Database::search("SELECT * FROM `watchlist` WHERE `product_id`='" . $selected_data["id"] . "'");
                            $watchlist_num = $watchlist_rs->num_rows;

                            if ($watchlist_num == 1) {
                            ?>
                                <button class="btn btn-light border">
                                    <i class="bi bi-heart fs-3"></i><i class="bi bi-check-lg"></i>
                                </button>
                            <?php
                            } else {
                            ?>
                                <button class="btn btn-light border fs-5" onclick='addToWatchlist(<?php echo ($selected_data["id"]); ?>)'>
                                    <i class="bi bi-heart fs-3"></i>+
                                </button>
                            <?php
                            }

                            $cart_rs = Database::search("SELECT * FROM `cart` WHERE `product_id`='" . $selected_data["id"] . "'");
                            $cart_num = $cart_rs->num_rows;

                            if ($cart_num == 1) {
                            ?>
                                <button class="btn btn-light border" onclick="addToCart(<?php echo ($selected_data['id']); ?>);">
                                    <i class="bi bi-cart-check fs-3"></i>
                                </button>
                            <?php
                            } else {
                            ?>
                                <button class="btn btn-light border" onclick="addToCart(<?php echo ($selected_data['id']); ?>);">
                                    <i class="bi bi-cart-plus fs-3"></i>
                                </button>
                            <?php
                            }
                            ?>

                        </div>
                    </div>
                <?php
                }
                ?>
            <?php
            }
            ?>

        </div>
    </div>

</div>

<div class="offset-2 offset-lg-3 col-8 col-lg-6 text-center mb-5">
    <nav aria-label="Page navigation example">
        <ul class="pagination pagination-lg justify-content-center">
            <li class="page-item">
                <a class="page-link" <?php if ($pageno <= 1) {
                                            echo ("#");
                                        } else {
                                        ?> onclick="advancedSearch('<?php echo ($pageno - 1); ?>');" <?php
                                                                                                    } ?> aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>
            <?php

            for ($x = 1; $x <= $number_of_pages; $x++) {
                if ($x == $pageno) {

            ?>
                    <li class="page-item active">
                        <a class="page-link" onclick="advancedSearch('<?php echo ($x); ?>');"><?php echo ($x); ?></a>
                    </li>
                <?php

                } else {

                ?>
                    <li class="page-item">
                        <a class="page-link" onclick="advancedSearch('<?php echo ($x); ?>');"><?php echo ($x); ?></a>
                    </li>
            <?php

                }
            }

            ?>

            <li class="page-item">
                <a class="page-link" <?php if ($pageno >= $number_of_pages) {
                                            echo ("#");
                                        } else {
                                        ?> onclick="advancedSearch('<?php echo ($pageno + 1); ?>');" <?php
                                                                                                    } ?> aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div>