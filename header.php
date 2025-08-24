<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />

    <title>Header</title>

</head>

<body>


    <div class="col-12" style="background-color: #e0e0e0;">
        <div class="row p-1">

            <div class="col-lg-2 col-4">
                <div class="col-12 mt-3">
                    <img src="resource/icon.png" class="header-icon" onclick="window.location='index.php'" />
                </div>
            </div>

            <div class="offset-lg-1 offset-1 col-lg-4 col-7 mt-3">
                <div class="row">
                    <div class="col-10">
                        <input type="text" class="form-control" placeholder="Enter keyword here..." id="searchText"/>
                    </div>
                    <div class="col-2 d-grid">
                        <button class="btn" onclick="basicSearch(0);"><i class="bi bi-search"></i></button>
                    </div>
                </div>
            </div>

            <div class="offset-lg-1 offset-0 col-lg-2 col-12">
                <div class="row">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-4 mt-2">
                                <img src="resource/new_user.png" class="acc-icon" />
                            </div>
                            <div class="col-8 d-grid text-center">
                                <div class="row">

                                    <?php

                                    session_start();
                                    if (isset($_SESSION["u"])) {
                                        $data = $_SESSION["u"];
                                    ?>
                                        <span style="font-size: 12px;">Welcome <?php echo ($data["fname"]); ?></span>
                                        <span><a href="#" onclick="signOut();">Sign Out</a></span>
                                    <?php

                                    } else {
                                    ?>
                                        <span style="font-size: 12px;">New to BuyCam? <a href="#" onclick="signInsignUp();">SignIn</a>/<a href="#" onclick="signInsignUp();">SignUp</a></span>
                                    <?php
                                    }

                                    ?>

                                    <div class="btn-group dropstart">
                                        <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            Accounts
                                        </button>
                                        <ul class="dropdown-menu" style="width: 250px;">
                                            <div class="col-12">
                                                <div class="row p-2 text-center">

                                                    <div class="col-12">
                                                        <div class="row">
                                                            <div class="col-12 text-center">
                                                                <a href="myProfile.php" style="font-size: 12px; color: #d18000;" class="text-decoration-none fw-bold">My Account</a>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                        </ul>
                                    </div>

                                    <!-- SignUp/SignIn Modal -->

                                    <div class="modal fade modal-xl" id="signInUpModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="col-12">
                                                        <div class="row p-2">

                                                            <div class="col-6 border-end">
                                                                <div class="row p-4">

                                                                    <div class="col-12">
                                                                        <div class="row text-start">
                                                                            <h2>SignIn to Your Account</h2>
                                                                            <h6 class="text-black-50 fs-5">Continue from where you stopped</h6>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-12 d-none mt-3" id="alert-signin">
                                                                        <div class="col-12 border-start border-5 border-danger rounded" style="background-color: rgb(241, 158, 158);">
                                                                            <span class="ms-3" id="msg-signin"></span>
                                                                        </div>
                                                                    </div>

                                                                    <?php

                                                                    $uname = "";
                                                                    $password = "";

                                                                    if (isset($_COOKIE["uname"])) {
                                                                        $uname = $_COOKIE["uname"];
                                                                    }

                                                                    if (isset($_COOKIE["password"])) {
                                                                        $password = $_COOKIE["password"];
                                                                    }

                                                                    ?>

                                                                    <div class="col-12 mt-3">
                                                                        <div class="row text-start">
                                                                            <span class="fs-5">Enter your Email</span>
                                                                            <input type="email" class="form-control" id="username" value="<?php echo ($uname); ?>" />
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-12 mt-3">
                                                                        <div class="row text-start">
                                                                            <span class="fs-5">Enter your Password</span>
                                                                            <input type="password" class="form-control" id="loginpw" value="<?php echo ($password); ?>" />
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-6 mt-3">
                                                                        <div class="form-check text-start">
                                                                            <input class="form-check-input" type="checkbox" id="rememberme">
                                                                            <label class="form-check-label"> Remember me </label>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-6 text-end mt-3">
                                                                        <a href="#" class="link-primary" onclick="forgotPassword();" id="fpassword"> Forgot Password ? </a>
                                                                    </div>

                                                                    <div class="col-12 mt-5">
                                                                        <div class="row">
                                                                            <div class="offset-4 col-4 d-grid">
                                                                                <button class="btn btn-outline-danger" onclick="signIn()">SignIn</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>

                                                            <div class="col-6">
                                                                <div class="row p-4">

                                                                    <div class="col-12">
                                                                        <div class="row text-start">
                                                                            <h2>SignUp to Your Account</h2>
                                                                            <h6 class="text-black-50 fs-5">Start your journey today</h6>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-12 d-none mt-3" id="alert-signup">
                                                                        <div class="col-12 border-start border-5 border-danger rounded" style="background-color: rgb(241, 158, 158);">
                                                                            <span class="ms-3" id="msg-signup"></span>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-12 mt-3">
                                                                        <div class="row text-start">
                                                                            <span class="fs-5">Enter your Email</span>
                                                                            <input type="email" class="form-control" id="e" />
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-12 mt-3">
                                                                        <div class="row text-start">
                                                                            <span class="fs-5">Enter your Number</span>
                                                                            <input type="text" class="form-control" id="m" />
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-6 mt-3">
                                                                        <div class="row text-start p-1">
                                                                            <span class="fs-5">First Name</span>
                                                                            <input type="text" class="form-control" id="fn" />
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-6 mt-3">
                                                                        <div class="row text-start p-1">
                                                                            <span class="fs-5">Last Name</span>
                                                                            <input type="text" class="form-control" id="ln" />
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-6 mt-3">
                                                                        <div class="row text-start">
                                                                            <span class="fs-5">Password</span>
                                                                            <div class="input-group">
                                                                                <input type="password" class="form-control" id="pw">
                                                                                <button class="btn btn-outline-secondary" type="button" id="pwb" onclick="showPassword();"><i class="bi bi-eye-fill"></i></button>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-6 mt-3">
                                                                        <div class="row text-start">
                                                                            <span class="fs-5">Confirm Password</span>
                                                                            <div class="input-group">
                                                                                <input type="password" class="form-control" id="rpw">
                                                                                <button class="btn btn-outline-secondary" type="button" id="rpwb" onclick="showPassword2();"><i class="bi bi-eye-fill"></i></button>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-12 mt-5">
                                                                        <div class="row">
                                                                            <div class="offset-4 col-4 d-grid">
                                                                                <button class="btn btn-outline-danger" onclick="signUp();">SignUp</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <div class="col-12">
                                                        <div class="row p-3">
                                                            <div class="offset-4 col-4 d-grid">
                                                                <button class="btn btn-warning text-dark" onclick="window.location='adminSignIn.php';">Sign In as an Admin</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- SignUp/SignIn Modal -->

                                    <!-- Forgot Password Modal -->

                                    <div class="modal" tabindex="-1" id="forgotPasswordModal">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Reset Password</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">

                                                    <div class="row g-3">

                                                        <div class="col-12 d-none mt-3" id="alert-forgotpw">
                                                            <div class="col-12 border-start border-5 border-danger rounded" style="background-color: rgb(241, 158, 158);">
                                                                <span class="ms-3" id="msg-forgotpw"></span>
                                                            </div>
                                                        </div>

                                                        <div class="col-6">
                                                            <label class="form-lable"> New Password </label>
                                                            <div class="input-group mb-3">
                                                                <input type="password" class="form-control" id="newPw">
                                                                <button class="btn btn-secondary" type="button" id="newI" onclick="showNewPw();"><i class="bi bi-eye-fill"></i></button>
                                                            </div>
                                                        </div>

                                                        <div class="col-6">
                                                            <label class="form-lable"> Re-type Password </label>
                                                            <div class="input-group mb-3">
                                                                <input type="password" class="form-control" id="retypeNewPw">
                                                                <button class="btn btn-secondary" type="button" id="retypeNewI" onclick="showRetypePw();"><i class="bi bi-eye-fill"></i></button>
                                                            </div>
                                                        </div>

                                                        <div class="col-12">
                                                            <label class="form-lable"> Verification Code </label>
                                                            <input type="text" class="form-control" id="vcode">
                                                        </div>

                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                                    <button type="button" class="btn btn-primary" onclick="resetPassowrd();"> Reset Password </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Forgot Password Modal -->

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-12">
                <div class="row">
                    <div class="col-2 mt-2">
                        <span><i class="bi bi-cart2 fs-2"></i></span>
                    </div>
                    <div class="col-10 d-grid mt-2">
                        <button class="btn" onclick="window.location='cart.php'">My Cart <i class="bi bi-caret-down-fill"></i></button>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="col-12 bg-warning">
        <div class="row p-1">

            <div class="offset-1 col-11">
                <div class="row">
                    <div class="col-12">
                        <div class="row">

                            <div class="col-2 text-center header-item p-3" onclick="window.location='photography.php'">
                                <span class="d-lg-block d-none"><i class="bi bi-camera-fill"></i> Photography <i class="bi bi-caret-down-fill"></i></span>
                                <span class="d-block d-lg-none"><i class="bi bi-camera-fill"></i></span>
                            </div>

                            <div class="col-2 text-center header-item p-3" onclick="window.location='videography.php'">
                                <span class="d-lg-block d-none"><i class="bi bi-camera-reels-fill"></i> Videography <i class="bi bi-caret-down-fill"></i></span>
                                <span class="d-block d-lg-none"><i class="bi bi-camera-reels-fill"></i></span>
                            </div>

                            <div class="col-2 text-center header-item p-3" onclick="window.location='lighting.php'">
                                <span class="d-lg-block d-none"><i class="bi bi-lightbulb-fill"></i> Lighting <i class="bi bi-caret-down-fill"></i></span>
                                <span class="d-block d-lg-none"><i class="bi bi-lightbulb-fill"></i></span>
                            </div>

                            <div class="col-2 text-center header-item p-3" onclick="window.location='drones.php'">
                                <span class="d-lg-block d-none"><i class="bi bi-airplane-engines-fill"></i> Drones <i class="bi bi-caret-down-fill"></i></span>
                                <span class="d-block d-lg-none"><i class="bi bi-airplane-engines-fill"></i></span>
                            </div>

                            <div class="col-2 text-center header-item p-3" onclick="window.location='optics.php'">
                                <span class="d-lg-block d-none"><i class="bi bi-headset-vr"></i> Optics <i class="bi bi-caret-down-fill"></i></span>
                                <span class="d-block d-lg-none"><i class="bi bi-headset-vr"></i></span>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>

<script src="script.js"></script>

</html>