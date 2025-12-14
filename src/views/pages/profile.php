<?php

?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/awesome/css/all.min.css" rel="stylesheet">
    <style>
        .h-100vh {
            height: 100vh !important;
        }

        .h-full {
            height: 100% !important;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Connect<span class="text-primary">Flow</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active btn btn-primary" aria-current="page" href="#">Log in</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            User name
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#"><i class="fa-regular fa-house me-2"></i>Home</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fa-regular fa-user me-2"></i>Profile</a>
                            </li>
                            <li><a class="dropdown-item" href="#"><i
                                        class="fa-regular fa-address-book me-2"></i>Contacts</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="#"><i
                                        class="fa-solid fa-arrow-right-from-bracket me-2"></i>Log out</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container-fluid">
        <h1>Profile</h1>
        <p>You can see all your profile details</p>
        <div class="row">
            <div class="col-4 border border-white rounded-2">
                <div class="w-75 mx-auto p-3 ">
                    <h3 class="mb-3 text-center">User name</h3>
                    <div class="ratio ratio-1x1 rounded-circle overflow-hidden border border-white">
                        <img src="..." class="img-fluid">
                    </div>
                </div>
            </div>
            <div class="col-8 p-3 border border-white rounded-2">
                <h6>Other details</h5>

                    <div class="row">
                        <div class="col">
                                <div>
                                    <p class="text-muted">Role</p>
                                    <p class="mt-0">Fullstack Dev</p>
                                </div>

                                <div>
                                    <p class="text-muted">Current Role</p>
                                    <p class="mt-0">Etudiant</p>
                                </div>

                                <div>
                                    <p class="text-muted">Organisation</p>
                                    <p class="mt-0">Youcode</p>
                                </div>
                            </div>

                            <div class="col">
                                <div>
                                    <p class="text-muted">Languages</p>
                                    <p class="mt-0">Java | Kotlin | PHP | JS</p>
                                </div>

                                <div>
                                    <p class="text-muted">Frameworks & Libs</p>
                                    <p class="mt-0">Springboot | React | Compose</p>
                                </div>

                                <div>
                                    <p class="text-muted">Last login</p>
                                    <p class="mt-0">Yesterday</p>
                                </div>
                            </div>
                    </div>


            </div>
        </div>
    </main>
    <script src="/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/awesome/js/all.min.js"></script>

</body>

</html>