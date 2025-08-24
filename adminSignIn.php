<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resource/logo.png">

    <title>Admin LogIn | BuyCam</title>

</head>

<body class="background">

    <div class="container-fluid vh-100 d-flex justify-content-center palet">
        <div class="row align-content-center">

            <div class="col-12 d-flex justify-content-center">
                <div class="row align-content-center">
                    <div class="col-12 p-2" style="background-color: rgba(243, 190, 75, 0.432); border-radius: 20px;">
                        <h3 class="text-center fw-bold">Welcome Admin</h3>
                    </div>
                    <div class="col-12 mt-3 schooled"></div>
                </div>
            </div>

            <div class="col-12 mt-4" style="background-color: rgba(243, 190, 75, 0.432); border-radius: 20px;">
                <div class="row p-4">

                    <div class="col-6 d-none d-lg-block border-end border-2 border-white vector"></div>
                    <div class="col-12 col-lg-6">
                        <div class="row g-2">

                            <div class="col-12">
                                <p class="fs-4">Admin LogIn</p>
                            </div>
                            <div class="col-12">
                                <label class="fs-5">Enter Your Email</label>
                                <input type="text" class="form-control" placeholder="example@gmail.com..." id="email" oninput="adminValidation();" />
                            </div>
                            <div class="col-12 d-none" id="alert">
                                <div class="col-12 border-start border-5 border-danger rounded" style="background-color: rgb(241, 158, 158);">
                                    <span class="ms-3" id="msg"></span>
                                </div>
                            </div>
                            <div class="col-6 d-grid">
                                <button class="btn btn-success" id="vcode" disabled onclick="sendVerification();">
                                    Send Verification Code
                                </button>
                            </div>
                            <div class="col-6 d-grid">
                                <button class="btn btn-danger" onclick="location.href='index.php'">Back To Home Page</button>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            <!-- Modal -->

            <div class="modal fade" id="adminLogInModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="staticBackdropLabel">Admin Verification</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">

                            <div class="row">

                                <div class="col-12">
                                    <div class="col-12 border-start border-5 border-primary rounded" style="background-color: #e7f2ff;" id="modelColor">
                                        <span class="ms-2" id="modelMsg"></span>
                                    </div>
                                </div>

                                <div class="col-12 mt-3">
                                    <label class="form-label">Enter your verification code</label>
                                    <input type="text" class="form-control" id="code" />
                                </div>

                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="logbtn" onclick="adminLogIn();">Log In</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal -->

            <div class="col-12 fixed-bottom d-none d-lg-block">
                <p class="text-center fw-bold">&copy; 2023 BuyCam.lk || All Right Reserved</p>
            </div>

        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>