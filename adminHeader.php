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

    <!-- Header -->
    <div class="col-12 border-bottom border-1 border-secondary" style="background-color: #e0e0e0;">
        <div class="row p-1">

            <div class="col-lg-2 col-4">
                <div class="col-12 pt-2 pb-2">
                    <img src="resource/icon.png" class="header-icon" onclick="window.location.reload()" />
                </div>
            </div>

            <?php

            $admin_rs = Database::search("SELECT * FROM `admin`");
            $admin_data = $admin_rs->fetch_assoc();

            ?>

            <div class="offset-5 col-4 d-lg-block d-none">
                <div class="row">
                    <div class="col-4 text-end">
                        <img src="resource/new_user.png" class="acc-icon" />
                    </div>
                    <div class="col-8 mt-2">
                        <span class="fs-5 fw-bold"><?php echo ($admin_data["fname"] . ' ' . $admin_data["lname"]); ?></span>
                    </div>
                </div>
            </div>

            <div class="col-1 text-end d-lg-block d-none">
                <span><i class="bi bi-box-arrow-left fs-1" onclick="adminSignOut()" style="cursor: pointer;"></i></span>
            </div>

            <div class="offset-6 col-lg-0 col-2 d-lg-none d-block p-1 text-end">
                <span class="btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight"><i class="bi bi-sliders fs-1"></i></span>
            </div>

            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                <div class="offcanvas-header">
                    <h4 class="offcanvas-title fw-bold" id="offcanvasRightLabel">Admin Option</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <div class="col-12">
                        <hr class="border-2" />
                    </div>

                    <div class="col-12">
                        <div class="row">
                            <div class="col-3 text-center">
                                <img src="resource/new_user.png" class="acc-icon" />
                            </div>
                            <div class="col-9 mt-2">
                                <span class="fs-5 fw-bold"><?php echo ($admin_data["fname"] . ' ' . $admin_data["lname"]); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mb-3">
                        <div class="offset-10 col-2 text-end d-grid">
                            <button class="btn btn-outline-warning text-dark" onclick="adminSignOut()"><i class="bi bi-box-arrow-left fs-1"></i></button>
                        </div>
                    </div>

                    <ul class="nav flex-column nav-pills me-3 gap-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <li class="nav-item col-12">
                            <a class="nav-link active text text-start adminHover" id="v-pills-home-tab" data-bs-toggle="pill" data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home" aria-selected="true">
                                <div class="row">
                                    <div class="col-2 border-end border-2">
                                        <span><i class="bi bi-speedometer2"></i></span>
                                    </div>
                                    <div class="col-10">
                                        <span>Dashboard</span>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item col-12 adminHover">
                            <a class="nav-link text-start adminHover" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="false">
                                <div class="row">
                                    <div class="col-2 border-end border-2">
                                        <span><i class="bi bi-camera-fill"></i></span>
                                    </div>
                                    <div class="col-10">
                                        <span>Products</span>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item col-12 adminHover">
                            <a class="nav-link text-start adminHover" id="v-pills-messages-tab" data-bs-toggle="pill" data-bs-target="#v-pills-messages" type="button" role="tab" aria-controls="v-pills-messages" aria-selected="false">
                                <div class="row">
                                    <div class="col-2 border-end border-2">
                                        <span><i class="bi bi-people-fill"></i></span>
                                    </div>
                                    <div class="col-10">
                                        <span>Users</span>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item col-12 adminHover">
                            <a class="nav-link text-start adminHover" id="v-pills-settings-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settings" type="button" role="tab" aria-controls="v-pills-settings" aria-selected="false">
                                <div class="row">
                                    <div class="col-2 border-end border-2">
                                        <span><i class="bi bi-clock-history"></i></span>
                                    </div>
                                    <div class="col-10">
                                        <span>Selling History</span>
                                    </div>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
    <!-- Header -->

    <script src="script.js"></script>
</body>


</html>