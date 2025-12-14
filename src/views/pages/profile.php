<?php
define('BASE_URL', '/connectsys/');
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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

<body>
    <?php require_once __DIR__ . "/components/header.php"; ?>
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
    <script src="<?= BASE_URL ?>public/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>public/assets/awesome/js/all.min.js"></script>

</body>

</html>