function viewPassword() {

    var input = document.getElementById("password");
    var icon = document.getElementById("icon");

    if (input.type == "password") {
        input.type = "text";
        icon.className = "bi bi-eye-fill";
    } else {
        input.type = "password";
        icon.className = "bi bi-eye-slash-fill";
    }
}

function signUp() {

    var fname = document.getElementById("fname");
    var lname = document.getElementById("lname");
    var email = document.getElementById("email");
    var password = document.getElementById("password");
    var mobile = document.getElementById("mobile");
    var gender = document.getElementById("gender");

    var form = new FormData();
    form.append("fname", fname.value);
    form.append("lname", lname.value);
    form.append("email", email.value);
    form.append("password", password.value);
    form.append("mobile", mobile.value);
    form.append("gender", gender.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4) {
            var text = request.responseText;
            if (text == "success") {
                window.location = "index.php";
            } else {
                alert(text);
            }

        }
    }

    request.open("POST", "signUpProcess.php", true);
    request.send(form);
}

var avm;

function adminVerification() {

    var email = document.getElementById("email");

    var f = new FormData();
    f.append("email", email.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                alert("Verification code has sent to your email");
                var modal = document.getElementById("modal");
                avm = new bootstrap.Modal(modal);
                avm.show();
            } else {
                alert(t);
            }
        }
    }

    r.open("POST", "adminVerificationProcess.php", true);
    r.send(f);
}

function verification() {

    var verificationCode = document.getElementById("verificationCode");

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                avm.hide();
                window.location = "adminPanel.php";
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "verificationProcess.php?verificationCode=" + verificationCode.value, true);
    r.send();
}

function signIn() {

    var email = document.getElementById("email");
    var password = document.getElementById("password");
    var rememberMe = document.getElementById("rememberMe");

    var f = new FormData();
    f.append("email", email.value);
    f.append("password", password.value);
    f.append("rememberMe", rememberMe.checked);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                window.location = "index.php";
            } else {
                alert(t);
            }
        }
    }

    r.open("POST", "signInProcess.php", true);
    r.send(f);
}

var fpm;

function forgotPassword() {

    var email = document.getElementById("email");

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                alert("Verification code has sent to your email");
                var m = document.getElementById("forgotPasswordModal");
                fpm = new bootstrap.Modal(m);
                fpm.show();
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "forgotPasswordProcess.php?email=" + email.value, true);
    r.send();
}

function viewNewPassword() {

    var input = document.getElementById("newPassword");
    var icon = document.getElementById("icon1");

    if (input.type == "password") {
        input.type = "text";
        icon.className = "bi bi-eye-fill";
    } else {
        input.type = "password";
        icon.className = "bi bi-eye-slash-fill";
    }
}

function viewConfirmPassword() {

    var input = document.getElementById("confirmPassword");
    var icon = document.getElementById("icon2");

    if (input.type == "password") {
        input.type = "text";
        icon.className = "bi bi-eye-fill";
    } else {
        input.type = "password";
        icon.className = "bi bi-eye-slash-fill";
    }
}

function resetPassword() {

    var email = document.getElementById("email");
    var newPassword = document.getElementById("newPassword");
    var confirmPassword = document.getElementById("confirmPassword");
    var verificationCode = document.getElementById("verificationCode");

    var f = new FormData();
    f.append("email", email.value);
    f.append("newPassword", newPassword.value);
    f.append("confirmPassword", confirmPassword.value);
    f.append("verificationCode", verificationCode.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                alert("Password reset successfully");
                fpm.hide();
            } else {
                alert(t);
            }
        }
    }

    r.open("POST", "resetPasswordProcess.php", true);
    r.send(f);
}

function signOut() {

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                window.location.reload();
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "signOutProcess.php", true);
    r.send();
}

function updateImg() {

    var img = document.getElementById("img");
    var file = document.getElementById("file");

    file.onchange = function () {
        var file1 = this.files[0];
        var url = window.URL.createObjectURL(file1);
        img.src = url;
    }
}

function updateProfile() {
    var fname = document.getElementById("fname");
    var lname = document.getElementById("lname");
    var mobile = document.getElementById("mobile");
    var line1 = document.getElementById("line1");
    var line2 = document.getElementById("line2");
    var province = document.getElementById("province");
    var district = document.getElementById("district");
    var city = document.getElementById("city");
    var pcode = document.getElementById("pcode");
    var image = document.getElementById("file");

    var f = new FormData();
    f.append("fname", fname.value);
    f.append("lname", lname.value);
    f.append("mobile", mobile.value);
    f.append("line1", line1.value);
    f.append("line2", line2.value);
    f.append("province", province.value);
    f.append("district", district.value);
    f.append("city", city.value);
    f.append("pcode", pcode.value);

    if (image.files.length == 0) {
        var confirmation = confirm("Are you sure you don't want to update Profile Image?");

        if (confirmation) {
            alert("You have not selected any image.");
        }

    } else {
        f.append("image", image.files[0]);
    }

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            alert(t);
        }
    }

    r.open("POST", "updateProfileProcess.php", true);
    r.send(f);
}

function filter(x) {
    var text = document.getElementById("text");

    var time = "0";

    if (document.getElementById("newest").checked) {
        time = "1";
    } else if (document.getElementById("oldest").checked) {
        time = "2";
    }

    var qty = "0";

    if (document.getElementById("qtyHigh").checked) {
        qty = "1";
    } else if (document.getElementById("qtyLow").checked) {
        qty = "2";
    }

    var condition = "0";

    if (document.getElementById("brandnew").checked) {
        condition = "1";
    } else if (document.getElementById("used").checked) {
        condition = "2";
    }

    var f = new FormData();
    f.append("text", text.value);
    f.append("time", time);
    f.append("qty", qty);
    f.append("condition", condition);
    f.append("page", x);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;

            document.getElementById("filterResults").innerHTML = t;
        }
    }

    r.open("POST", "filterProcess.php", true);
    r.send(f);
}

function clearFilter() {
    window.location.reload();
}

function load_model() {
    var brand = document.getElementById("brand").value;

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;

            document.getElementById("model").innerHTML = t;
        }
    }

    r.open("GET", "loadModel.php?brand=" + brand, true);
    r.send();

}

function addProductImage() {
    var image = document.getElementById("fileChooser");

    image.onchange = function () {

        var file_count = image.files.length;

        if (file_count <= 3) {

            for (var x = 0; x < file_count; x++) {
                var file = this.files[x];
                var url = window.URL.createObjectURL(file);

                document.getElementById("fileChooser" + x).src = url;
            }

        } else {
            alert("Please select 3 or less than 3 images.");
        }
    }
}

function addProduct() {
    var brand = document.getElementById("brand");
    var model = document.getElementById("model");
    var title = document.getElementById("title");
    var colour = document.getElementById("colour");

    var condition = 0;
    if (document.getElementById("brandNew").checked) {
        condition = 1;
    } else if (document.getElementById("used").checked) {
        condition = 2;
    }

    var price = document.getElementById("price");
    var deliveryFee = document.getElementById("deliveryFee");
    var qty = document.getElementById("qty");
    var description = document.getElementById("description");
    var image = document.getElementById("fileChooser");

    var f = new FormData();

    f.append("brand", brand.value);
    f.append("model", model.value);
    f.append("title", title.value);
    f.append("colour", colour.value);
    f.append("condition", condition);
    f.append("price", price.value);
    f.append("deliveryFee", deliveryFee.value);
    f.append("qty", qty.value);
    f.append("description", description.value);

    var file_count = image.files.length;

    for (var x = 0; x < file_count; x++) {
        f.append("image" + x, image.files[x]);
    }

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "Product image added successfully") {
                window.location.reload();
            } else {
                alert(t);
            }
        }
    }

    r.open("POST", "addProductProcess.php", true);
    r.send(f);
}

function changeStatus(id) {

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "deactivated") {
                alert("Product Deactivated");
                window.location.reload();
            } else if (t == "activated") {
                alert("Product Activated");
                window.location.reload();
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "changeStatusProcess.php?productId=" + id, true);
    r.send();
}

function sendProductId(id) {

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                // update();
                window.location = "updateProduct.php";
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "sendProductIdProcess.php?productId=" + id, true);
    r.send();
}

function updateProduct() {

    var title = document.getElementById("title");
    var deliveryFee = document.getElementById("deliveryFee");
    var qty = document.getElementById("qty");
    var description = document.getElementById("description");
    var images = document.getElementById("fileChooser");

    var f = new FormData();
    f.append("title", title.value);
    f.append("deliveryFee", deliveryFee.value);
    f.append("qty", qty.value);
    f.append("description", description.value);

    var image_count = images.files.length;

    for (var x = 0; x < image_count; x++) {
        f.append("image" + x, images.files[x]);
    }

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            alert(t);
        }
    }

    r.open("POST", "updateProductProcess.php", true);
    r.send(f);
}

function deleteProduct(id) {

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                alert("Product deleted");
                window.location.reload();
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "deleteProductProcess.php?id=" + id, true);
    r.send();
}

function search(x) {

    var select = document.getElementById("select");
    var input = document.getElementById("input");

    var f = new FormData();
    f.append("select", select.value);
    f.append("input", input.value);
    f.append("page", x);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("searchResults").innerHTML = t;
        }
    }

    r.open("POST", "searchProcess.php", true);
    r.send(f);
}

function advancedSearch(x) {

    var text = document.getElementById("text");
    var brand = document.getElementById("brand");
    var model = document.getElementById("model");
    var colour = document.getElementById("colour");
    var priceFrom = document.getElementById("priceFrom");
    var priceTo = document.getElementById("priceTo");
    var condition = "0";

    if (document.getElementById("brandnew").checked) {
        condition = "1";
    } else if (document.getElementById("used").checked) {
        condition = "2";
    }

    var price = "0";

    if (document.getElementById("priceHigh").checked) {
        price = "1";
    } else if (document.getElementById("priceLow").checked) {
        price = "2";
    }

    var qty = "0";

    if (document.getElementById("qtyHigh").checked) {
        qty = "1";
    } else if (document.getElementById("qtyLow").checked) {
        qty = "2";
    }

    var f = new FormData();
    f.append("text", text.value);
    f.append("brand", brand.value);
    f.append("model", model.value);
    f.append("colour", colour.value);
    f.append("condition", condition);
    f.append("priceFrom", priceFrom.value);
    f.append("priceTo", priceTo.value);
    f.append("price", price);
    f.append("qty", qty);
    f.append("page", x);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("searchResults").innerHTML = t;
        }
    }

    r.open("POST", "advancedSearchProcess.php", true);
    r.send(f);
}

function clearSearch() {
    window.location.reload();
}

function addToWatchlist(id) {
    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                window.location.reload();
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "addToWatchlistProcess.php?id=" + id, true);
    r.send();
}

function removeFromWatchlist(id) {

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                window.location.reload();
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "removeFromWatchlistProcess.php?id=" + id, true);
    r.send();

}

function addToCart(id) {

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                window.location.reload();
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "addToCartProcess.php?id=" + id, true);
    r.send();
}

function removeFromCart(id) {

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                window.location.reload();
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "removeFromCartProcess.php?id=" + id, true);
    r.send();
}

function buyNow(id) {

    var qty = document.getElementById("qty").value;

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            var JS_obj = JSON.parse(t);

            var email = JS_obj["email"];
            var total = JS_obj["total"];

            if (t == "1") {
                alert("Please log in or sign up");
                window.location = "signIn.php";
            } else if (t == "2") {
                alert("Please update your profile");
                window.location = "myProfile.php";
            } else {
                // Payment completed. It can be a successful failure.
                payhere.onCompleted = function onCompleted(orderId) {
                    console.log("Payment completed. OrderID:" + orderId);

                    saveInvoice(orderId, id, email, total, qty);

                    // Note: validate the payment and show success or failure page to the customer
                };

                // Payment window closed
                payhere.onDismissed = function onDismissed() {
                    // Note: Prompt user to pay again or show an error page
                    console.log("Payment dismissed");
                };

                // Error occurred
                payhere.onError = function onError(error) {
                    // Note: show an error page
                    console.log("Error:" + error);
                };

                // Put the payment variables here
                var payment = {
                    "sandbox": true,
                    "merchant_id": "1221854",    // Replace your Merchant ID
                    "return_url": "http://localhost/mobile/cart.php?id=" + id,     // Important
                    "cancel_url": "http://localhost/mobile/cart.php?id=" + id,     // Important
                    "notify_url": "http://sample.com/notify",
                    "order_id": JS_obj["id"],
                    "items": JS_obj["title"],
                    "amount": JS_obj["total"],
                    "currency": "LKR",
                    "hash": JS_obj["hash"], // *Replace with generated hash retrieved from backend
                    "first_name": JS_obj["fname"],
                    "last_name": JS_obj["lname"],
                    "email": email,
                    "phone": JS_obj["mobile"],
                    "address": JS_obj["address"],
                    "city": JS_obj["city"],
                    "country": "Sri Lanka",
                    "delivery_address": JS_obj["address"],
                    "delivery_city": JS_obj["city"],
                    "delivery_country": "Sri Lanka",
                    "custom_1": "",
                    "custom_2": ""
                };

                // Show the payhere.js popup, when "PayHere Pay" is clicked
                // document.getElementById('payhere-payment').onclick = function (e) {
                payhere.startPayment(payment);
                // };
            }
        }
    }

    r.open("GET", "buyNowProcess.php?id=" + id + "&qty=" + qty, true);
    r.send();
}

function saveInvoice(orderId, id, email, total, qty) {

    var f = new FormData();
    f.append("orderId", orderId);
    f.append("id", id);
    f.append("email", email);
    f.append("total", total);
    f.append("qty", qty);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                window.location = "invoice.php?orderId=" + orderId;
            } else {
                alert(t);
            }
        }
    }

    r.open("POST", "saveInvoice.php", true);
    r.send(f);
}

function printInvoice() {
    var body = document.body.innerHTML;
    var page = document.getElementById("page").innerHTML;
    document.body.innerHTML = page;
    window.print();
    document.body.innerHTML = body;
}

function adminSignOut() {

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                window.location = "signIn.php";
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "adminSignOutProcess.php", true);
    r.send();
}

function blockUser(email) {

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState == 4) {
            var t = request.responseText;
            if (t == "blocked") {
                document.getElementById("blockUser" + email).innerHTML = "UNBLOCK";
                document.getElementById("blockUser" + email).classList = "btn btn-outline-primary fw-bold";
            } else if (t == "unblocked") {
                document.getElementById("blockUser" + email).innerHTML = "BLOCK";
                document.getElementById("blockUser" + email).classList = "btn btn-outline-danger fw-bold";
            } else {
                alert(t);
            }
        }
    }

    request.open("GET", "blockUserProcess.php?email=" + email, true);
    request.send();
}

function searchByInvoiceId() {
    var invoice_id = document.getElementById("invoice_id").value;

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("results").innerHTML = t;
        }
    }

    r.open("GET", "searchByInvoiceIdProcess.php?invoice_id=" + invoice_id, true);
    r.send();
}

function sellingHistorySearch() {

    var fromDate = document.getElementById("fromDate").value;
    var toDate = document.getElementById("toDate").value;

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("results").innerHTML = t;
        }
    }

    r.open("GET", "sellingHistorySearchProcess.php?fromDate=" + fromDate + "&toDate=" + toDate, true);
    r.send();
}