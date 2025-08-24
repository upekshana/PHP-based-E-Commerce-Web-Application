<?php

require "connection.php";

if (isset($_GET["brand"])) {

    $brand = $_GET["brand"];

    $model_rs = Database::search("SELECT * FROM `model` WHERE `brand_id`='" . $brand . "'");
    $model_num = $model_rs->num_rows;

    if ($model_num > 0) {

        for ($x = 0; $x < $model_num; $x++) {

            $model_data = $model_rs->fetch_assoc();

?>

            <option value="<?php echo ($model_data["id"]); ?>"><?php echo ($model_data["name"]); ?></option>

<?php

        }

    } else {

        $all_model_rs = Database::search("SELECT * FROM `model`");
        $all_model_num = $all_model_rs->num_rows;

        for($y = 0; $y < $all_model_num; $y++){

            $all_model_data = $all_model_rs->fetch_assoc();

            ?>
            
            <option value="<?php echo ($all_model_data["id"]); ?>"><?php echo ($all_model_data["name"]); ?></option>
            
            <?php
        }
    }
}

?>