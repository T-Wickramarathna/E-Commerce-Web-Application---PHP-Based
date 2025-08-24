var signInModal
function signInsignUp() {
    var modal = document.getElementById("signInUpModal");
    signInModal = new bootstrap.Modal(modal);
    signInModal.show();
}

function signUp() {
    var email = document.getElementById("e").value;
    var mobile = document.getElementById("m").value;
    var fname = document.getElementById("fn").value;
    var lname = document.getElementById("ln").value;
    var password = document.getElementById("pw").value;
    var repassword = document.getElementById("rpw").value;

    var f = new FormData();
    f.append("e", email);
    f.append("m", mobile);
    f.append("fn", fname);
    f.append("ln", lname);
    f.append("pw", password);
    f.append("rpw", repassword);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "Success") {
                $("#signInUpModal").load(location.href + " #signInUpModal>*", "");
                alert("Account created successfully. Please Sign In")
            } else {
                document.getElementById("alert-signup").classList = "d-block";
                document.getElementById("msg-signup").innerHTML = '<i class="bi bi-exclamation-triangle-fill text-danger"></i>' + ' ' + t
            }
        }
    }

    r.open("POST", "signUpProcess.php", true);
    r.send(f);
}

function showPassword() {

    var input = document.getElementById("pw");
    var button = document.getElementById("pwb");

    if (input.type == "password") {
        input.type = "text";
        button.innerHTML = "<i class = 'bi bi-eye-slash-fill'></i>";
    } else {
        input.type = "password";
        button.innerHTML = "<i class='bi bi-eye-fill'></i>";
    }


}

function showPassword2() {

    var input = document.getElementById("rpw");
    var button = document.getElementById("rpwb");

    if (input.type == "password") {
        input.type = "text";
        button.innerHTML = "<i class = 'bi bi-eye-slash-fill'></i>";
    } else {
        input.type = "password";
        button.innerHTML = "<i class='bi bi-eye-fill'></i>";
    }


}

function signIn() {

    var uname = document.getElementById("username");
    var loginpw = document.getElementById("loginpw");
    var rememberme = document.getElementById("rememberme");

    var f = new FormData();

    f.append("un", uname.value);
    f.append("pw", loginpw.value);
    f.append("rme", rememberme.checked);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "Success") {
                window.location.reload();
            } else {
                document.getElementById("alert-signin").classList = "d-block";
                document.getElementById("msg-signin").innerHTML = '<i class="bi bi-exclamation-triangle-fill text-danger"></i>' + ' ' + t
            }
        }
    };

    r.open("POST", "signInProcess.php", true);
    r.send(f);

}

function signOut() {
    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;

            if (t == "Success") {

                window.location.reload();

            } else {
                alert(t);
            }

        }
    };

    r.open("GET", "signOutProcess.php", true);
    r.send();
}

var forgotpwModal;
function forgotPassword() {

    var email = document.getElementById("username").value;
    var button = document.getElementById("fpassword");
    button.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>';
    button.setAttribute("disabled", "");

    var f = new FormData();
    f.append("email", email);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "Success") {
                alert("Verification code has sent to your email, Please check your email");
                button.innerHTML = 'Forgot Password';
                button.removeAttribute("disabled");
                var fPwmodal = document.getElementById("forgotPasswordModal");
                forgotpwModal = new bootstrap.Modal(fPwmodal);
                forgotpwModal.show();
            } else {
                alert(t);
            }
        }
    }

    r.open("POST", "forgotPasswordProcess.php", true);
    r.send(f);

}

function showNewPw() {

    var input = document.getElementById("newPw");
    var button = document.getElementById("newI");

    if (input.type == "password") {
        input.type = "text";
        button.innerHTML = "<i class = 'bi bi-eye-slash-fill'></i>";
    } else {
        input.type = "password";
        button.innerHTML = "<i class='bi bi-eye-fill'></i>";
    }


}

function showRetypePw() {

    var input = document.getElementById("retypeNewPw");
    var button = document.getElementById("retypeNewI");

    if (input.type == "password") {
        input.type = "text";
        button.innerHTML = "<i class = 'bi bi-eye-slash-fill'></i>";
    } else {
        input.type = "password";
        button.innerHTML = "<i class='bi bi-eye-fill'></i>";
    }


}

function resetPassowrd() {

    var email = document.getElementById("username").value;
    var newPw = document.getElementById("newPw").value;
    var retypeNewPw = document.getElementById("retypeNewPw").value;
    var verification = document.getElementById("vcode").value;

    var f = new FormData();
    f.append("e", email);
    f.append("npw", newPw);
    f.append("rnpw", retypeNewPw);
    f.append("v", verification);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "Success") {
                alert("Password changed successfully !");
                forgotpwModal.hide();
                $("#signInUpModal").load(location.href + " #signInUpModal>*", "");
            } else {
                document.getElementById("alert-forgotpw").classList = "d-block";
                document.getElementById("msg-forgotpw").innerHTML = '<i class="bi bi-exclamation-triangle-fill text-danger"></i>' + ' ' + t;
            }
        }
    }

    r.open("POST", "resetPasswordProcess.php", true);
    r.send(f);

}

function adminValidation() {
    var email = document.getElementById("email");

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "Success") {
                document.getElementById("vcode").removeAttribute("disabled");
                document.getElementById("alert").classList = "d-none";
            } else {
                document.getElementById("vcode").setAttribute("disabled", "");
                document.getElementById("alert").classList = "d-block";
                document.getElementById("msg").innerHTML = '<i class="bi bi-exclamation-triangle-fill text-danger"></i>' + ' ' + t;
            }
        }
    }

    var f = new FormData();
    f.append("e", email.value);

    r.open("POST", "emailVerificationProcess.php", true);
    r.send(f);
}

var av;
function sendVerification() {
    var send_btn = document.getElementById("vcode");
    send_btn.innerHTML = '<div class="spinner-grow spinner-grow-sm text-light" role="status"><span class="visually-hidden">Loading...</span></div >';
    send_btn.setAttribute("disabled", "");
    var email = document.getElementById("email");

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "Success") {
                send_btn.removeAttribute("disabled");
                send_btn.innerHTML = "Re-send Verification Code";
                var adminVerificationModal = document.getElementById("adminLogInModal");
                av = new bootstrap.Modal(adminVerificationModal);
                av.show();
                document.getElementById("modelMsg").innerHTML = '<i class="bi bi-info-circle-fill text-primary"></i>' + ' ' + 'Verification code has sent to your email. Please check your inbox';
            } else {
                // msgDown(t);
                alert(t);
                send_btn.removeAttribute("disabled");
                send_btn.innerHTML = "Re-send Verification Code";
            }
        }
    }

    var f = new FormData();
    f.append("e", email.value);

    r.open("POST", "adminSendEmailProcess.php", true);
    r.send(f);
}

function adminLogIn() {
    var code = document.getElementById("code");

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                av.hide();
                window.location = "adminPanel.php";
                $("#admins").load(location.href + " #admins>*", "");
            } else {
                document.getElementById("modelMsg").innerHTML = '<i class="bi bi-exclamation-triangle-fill text-danger"></i>' + ' ' + t;
                document.getElementById("modelColor").style.backgroundColor = "rgb(241, 158, 158)";
                document.getElementById("modelColor").classList.add("border-danger");
            }
        }
    }

    r.open("GET", "adminLogInProcess.php?c=" + code.value, true);
    r.send();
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

            if (t == "Success") {

                window.location = 'adminSignIn.php';

            } else {
                alert(t);
            }

        }
    };

    r.open("GET", "adminSignOutProcess.php", true);
    r.send();
}

function showProfilePw(pw, icon) {
    if (pw.type == "password") {
        pw.type = "text";
        icon.innerHTML = "<i class = 'bi bi-eye-slash-fill'></i>";
    } else {
        pw.type = "password";
        icon.innerHTML = "<i class='bi bi-eye-fill'></i>";
    }
}

function saveProfile() {
    var fname = document.getElementById("fname");
    var lname = document.getElementById("lname");
    var mobile = document.getElementById("mobile");
    var line1 = document.getElementById("line1");
    var line2 = document.getElementById("line2");
    var province = document.getElementById("province");
    var district = document.getElementById("district");
    var city = document.getElementById("city");
    var pcode = document.getElementById("pcode");

    var f = new FormData();
    f.append("fn", fname.value);
    f.append("ln", lname.value);
    f.append("m", mobile.value);
    f.append("l1", line1.value);
    f.append("l2", line2.value);
    f.append("p", province.value);
    f.append("d", district.value);
    f.append("c", city.value);
    f.append("pc", pcode.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            alert(t);
            location.reload();
        }
    }

    r.open("POST", "updateProfileProcess.php", true);
    r.send(f);
}

function addNewProduct() {

    var category = document.getElementById("category");
    var brand = document.getElementById("brand");
    var model = document.getElementById("model");
    var title = document.getElementById("title");

    var condition = 0;
    if (document.getElementById("b").checked) {
        condition = 1;
    } else if (document.getElementById("u").checked) {
        condition = 2;
    }

    var qty = document.getElementById("qty");
    var cost = document.getElementById("cost");
    var dwc = document.getElementById("dwc");
    var doc = document.getElementById("doc");
    var kf1 = document.getElementById("kf1");
    var kf2 = document.getElementById("kf2");
    var kf3 = document.getElementById("kf3");
    var kf4 = document.getElementById("kf4");
    var desc = document.getElementById("desc");
    var image = document.getElementById("filechoose");

    var f = new FormData();
    f.append("ca", category.value);
    f.append("b", brand.value);
    f.append("m", model.value);
    f.append("t", title.value);
    f.append("con", condition);
    f.append("qty", qty.value);
    f.append("cost", cost.value);
    f.append("dwc", dwc.value);
    f.append("doc", doc.value);
    f.append("kf1", kf1.value);
    f.append("kf2", kf2.value);
    f.append("kf3", kf3.value);
    f.append("kf4", kf4.value);
    f.append("desc", desc.value);

    var file_count = image.files.length;

    for (var x = 0; x < file_count; x++) {

        f.append("image" + x, image.files[x]);
    }

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText
            if (t == "Product added successfully") {
                alert("Product added successfully");
                window.location.reload();
            } else {
                alert(t);
            }
        }
    }

    r.open("POST", "addProductProccess.php", true);
    r.send(f);

}

function changeStatus(id) {

    var product_id = id;

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;

            if (t == "deactivated") {

                alert("Product Deactivated");
                $("#productDiv").load(location.href + " #productDiv>*", "");

            } else if (t == "activated") {

                alert("Product Activated");
                $("#productDiv").load(location.href + " #productDiv>*", "");

            } else {
                alert(t);
            }

        }
    }

    r.open("GET", "changeStatusProcess.php?p=" + product_id, true);
    r.send();

}

function sendPid(id) {

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;

            if (t == "Success") {
                window.location = "updateProduct.php";
            } else {
                alert(t);
            }

        }
    }

    r.open("GET", "sendProductIdProcess.php?id=" + id, true);
    r.send();

}

function updateProduct() {

    var title = document.getElementById("title");
    var qty = document.getElementById("qty");
    var delivery_within_colombo = document.getElementById("dwc");
    var delivery_outof_colombo = document.getElementById("doc");
    var kf1 = document.getElementById("kf1");
    var kf2 = document.getElementById("kf2");
    var kf3 = document.getElementById("kf3");
    var kf4 = document.getElementById("kf4");
    var description = document.getElementById("desc");
    var images = document.getElementById("filechoose");

    var f = new FormData();
    f.append("t", title.value);
    f.append("q", qty.value);
    f.append("dwc", delivery_within_colombo.value);
    f.append("doc", delivery_outof_colombo.value);
    f.append("kf1", kf1.value);
    f.append("kf2", kf2.value);
    f.append("kf3", kf3.value);
    f.append("kf4", kf4.value);
    f.append("d", description.value);

    var img_count = images.files.length;

    for (var x = 0; x < img_count; x++) {
        f.append("i" + x, images.files[x]);
    }

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "Product has been Updated !") {
                alert(t);
                window.location.reload();
            } else {
                alert(t);
            }
        }
    }

    r.open("POST", "updateProductProcess.php", true);
    r.send(f);

}

function loadMainImg(id) {
    var img = document.getElementById("productImg" + id).src;
    var main = document.getElementById("main_img");
    main.style.backgroundImage = "url('" + img + "')";
    main.style.backgroundSize = "contain";
    main.style.backgroundRepeat = "no-repeat";
    main.style.backgroundPosition = "center";
}

function sort(x) {

    var search = document.getElementById("s");
    var time = "0";

    if (document.getElementById("n").checked) {
        time = "1";
    } else if (document.getElementById("o").checked) {
        time = "2";
    }

    var qty = "0";

    if (document.getElementById("h").checked) {
        qty = "1";
    } else if (document.getElementById("l").checked) {
        qty = "2";
    }

    var condition = "0";

    if (document.getElementById("b").checked) {
        condition = "1";
    } else if (document.getElementById("u").checked) {
        condition = "2";
    }

    var f = new FormData();
    f.append("s", search.value);
    f.append("t", time);
    f.append("q", qty);
    f.append("c", condition);
    f.append("page", x);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("sort").innerHTML = t;
        }
    }

    r.open("POST", "sortProcess.php", true);
    r.send(f);

}

function clearSort() {
    $("#filters").load(location.href + " #filters>*", "");
}

function clearSort2() {
    $("#photographyFilter").load(location.href + " #photographyFilter>*", "");
}

function clearSort3() {
    $("#videographyFilter").load(location.href + " #videographyFilter>*", "");
}

function clearSort4() {
    $("#LightingFilter").load(location.href + " #LightingFilter>*", "");
}

function clearSort5() {
    $("#droneFilter").load(location.href + " #droneFilter>*", "");
}

function clearSort6() {
    $("#opticsFilter").load(location.href + " #opticsFilter>*", "");
}

function clearSort7() {
    $("#lensesFilter").load(location.href + " #lensesFilter>*", "");
}

function qty_increase(qty) {
    var input = document.getElementById("qty_input");

    if (input.innerHTML < qty) {
        var newValue = parseInt(input.innerHTML) + 1;
        input.innerHTML = newValue;
    } else {
        alert("Maximun quantity has achived");
        input.innerHTML = qty;
    }
}

function qty_decrease() {
    var input = document.getElementById("qty_input");

    if (input.innerHTML > 1) {
        var newValue = parseInt(input.innerHTML) - 1;
        input.innerHTML = newValue;
    } else {
        alert("Minimum quantity has achived");
        input.innerHTML = 1;
    }
}

function addToCart(id) {
    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            alert(t);
            window.location.reload("cart.php");
        }
    }

    r.open("GET", "addToCartProcess.php?id=" + id, true);
    r.send();
}

function addToWatchlist(id) {
    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "removed") {
                document.getElementById("heart" + id).style.classList = "bi bi-heart";
                window.location.reload();
            } else if (t == "added") {
                document.getElementById("heart" + id).style.classList = "bi bi-heart-fill";
                window.location.reload();
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "addToWatchlistProcess.php?id=" + id, true);
    r.send();
}

function deleteFromCart(id) {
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

    r.open("GET", "deleteFromCartProcess.php?id=" + id, true);
    r.send();
}

function removeFromWatchlist(id) {
    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "seccess") {
                window.location.reload();
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "removeWatchlistProcess.php?id=" + id, true);
    r.send();
}

function basicSearch(x) {

    var txt = document.getElementById("searchText");

    var f = new FormData();
    f.append("t", txt.value);
    f.append("page", x);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("searchResult").innerHTML = t;
        }
    }

    r.open("POST", "basicSearchProcess.php", true);
    r.send(f);

}

function payNow(id) {
    var qty = document.getElementById("qty_input").innerHTML;
    // alert(qty);
    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            var obj = JSON.parse(t);
            // alert(t);

            var mail = obj["umail"];
            var amount = obj["amount"];

            if (t == 1) {
                alert("Please login.");
                window.location = "index.php";
            } else if (t == 2) {
                alert("Please Update your profile");
                window.location = "userProfile.php";
            } else {
                // Payment completed. It can be a successful failure.
                payhere.onCompleted = function onCompleted(orderId) {
                    console.log("Payment completed. OrderID:" + orderId);

                    saveInvoice(orderId, id, mail, amount, qty);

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
                    "merchant_id": "1221899",    // Replace your Merchant ID
                    "return_url": "http://localhost/buycam/cart.php?id=" + id,     // Important
                    "cancel_url": "http://localhost/buycam/cart.php?id=" + id,     // Important
                    "notify_url": "http://sample.com/notify",
                    "order_id": obj["id"],
                    "items": obj["item"],
                    "amount": amount,
                    "currency": "LKR",
                    "hash": obj["hash"], // *Replace with generated hash retrieved from backend
                    "first_name": obj["fname"],
                    "last_name": obj["lname"],
                    "email": mail,
                    "phone": obj["mobile"],
                    "address": obj["address"],
                    "city": obj["city"],
                    "country": "Sri Lanka",
                    "delivery_address": obj["address"],
                    "delivery_city": obj["city"],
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

function saveInvoice(orderId, id, mail, amount, qty) {

    var f = new FormData();
    f.append("o", orderId);
    f.append("i", id);
    f.append("m", mail);
    f.append("a", amount);
    f.append("q", qty);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "1") {
                window.location = "invoice.php?id=" + orderId;
            } else {
                alert(t);
            }
        }
    }

    r.open("POST", "saveInvoice.php", true);
    r.send(f);
}

function activateUser(id) {
    var r = new XMLHttpRequest;

    r.onreadystatechange = function () {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "Admin Deactivated") {
                alert(t);
                $("#userDiv").load(location.href + " #userDiv>*", "");
            } else if (t == "Admin Activated") {
                alert(t);
                $("#userDiv").load(location.href + " #userDiv>*", "");
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "userBlockProcess.php?id=" + id, true);
    r.send();
}