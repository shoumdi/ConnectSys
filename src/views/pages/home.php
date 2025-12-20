<?php
// $_GET[''];
define('BASE_URL', '/connectsys/');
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
    <?php require_once __DIR__ . "/components/header.php"; ?>
    <main class="container-fluid">
        <div class="w-50 mx-auto py-5">
            <h1 class="text-center">Welcome to Connect<span class="text-primary">Flow</span></h1>
            <p class="text-center">Rejoignez notre communauté dès aujourd'hui et découvrez toutes les fonctionnalités que nous avons à
                offrir.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="<?= BASE_URL ?>public/signup" class="btn btn-primary">Sign up</a>
                <a href="<?= BASE_URL ?>public/login" class="btn btn-outline-primary">login</a>
            </div>
        </div>

    </main>
    <script src="<?= BASE_URL ?>public/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>public/assets/awesome/js/all.min.js"></script>

</body>

</html>