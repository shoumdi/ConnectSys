<?php
// $_GET[''];
define('BASE_URL', '/ConnectSys/');
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ConnectSys</title>
    <link href="<?= BASE_URL ?>public/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>public/assets/awesome/css/all.min.css" rel="stylesheet">
    <style>
        .h-100vh {
            height: 100vh !important;
        }

        .h-full {
            height: 100% !important;
        }
    </style>
</head>

<body class="">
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
                        <a class="nav-link active btn btn-primary" aria-current="page" href="<?= BASE_URL ?>app/views/pages/login.php">Log in</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle h-75 ratio ratio-1x1" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                            <img class="w-100 h-100 rounded-circle" 
                            src="https://images.unsplash.com/photo-1764076327046-fe35f955cba1?q=80&w=870&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fa-regular fa-house me-2"></i>Home</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fa-regular fa-user me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fa-regular fa-address-book me-2"></i>Contacts</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="#"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Log out</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container-fluid">
        <div class="w-50 mx-auto py-5">
            <h1 class="text-center">Welcome to Connect<span class="text-primary">Flow</span></h1>
            <p class="text-center">Rejoignez notre communauté dès aujourd'hui et découvrez toutes les fonctionnalités que nous avons à
                offrir.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="<?= BASE_URL ?>app/views/pages/signup.php" class="btn btn-primary">Sign up</a>
                <a href="<?= BASE_URL ?>app/views/pages/login.php" class="btn btn-outline-primary">login</a>
            </div>
        </div>

    </main>
    <script src="<?= BASE_URL ?>public/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>public/assets/awesome/js/all.min.js"></script>

</body>

</html>