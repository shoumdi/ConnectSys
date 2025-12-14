<?php
define('BASE_URL', '/connectsys/');
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="<?= BASE_URL ?>/public/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/public/assets/awesome/css/all.css" rel="stylesheet">
    <style>
        .h-100vh {
            height: 100vh !important;
        }

        .h-full {
            height: 100% !important;
        }
    </style>
</head>

<body class="container h-100vh p-3">
    <div class="h-full row rounded-2 overflow-hidden">
        <div class="d-none d-md-block col-md-6">
            <img class="img-fluid" alt="wallpaper" src="<?= BASE_URL ?>/public/assets/images/login_illus.jpg">
        </div>
        <div class="align-items-center col-md-6 row justify-content-center align-items-center">
            <div class="w-75">
                <h4 class="">Create an account</h4>
                <form class="d-flex flex-column gap-3" method="POST" action="<?= BASE_URL ?>public/register">
                    <div class="form-group">
                        <label for="fname">Full name</label>
                        <input type="text" class="form-control" name="fname" aria-required="true">
                        <small name="nameErr"
                            class="form-text text-muted d-none">We'll never share your email with
                            anyone
                            else.</small>
                    </div>
                    <div class="form-group">
                        <label for="femail">Email</label>
                        <input type="email" class="form-control" name="femail">
                        <small name="emailErr" class="form-text text-muted d-none">We'll never share your email with
                            anyone
                            else.</small>
                    </div>
                    <div class="form-group d-flex flex-column">
                        <label for="fpassword">Password</label>
                        <input name="fpassword" type="password" class="form-control">
                        <small name="emailErr" class="form-text text-muted d-none">We'll never share your email with
                            anyone
                            else.</small>
                    </div>
                    <input type="submit" class="w-100 btn btn-primary" value="Sign in">

                    <div class="d-flex flex-column gap-3">
                        <span class="align-self-center">Or Signup with</span>
                        <div class="d-flex flex-row gap-2">
                            <button type="button" name="google-signin" class="w-100 btn btn-outline-secondary"><i
                                    class="fa-brands fa-google me-3"></i>Google</button type="button">
                            <button type="button" name="facebook-signin" class="w-100 btn btn-outline-secondary"><i
                                    class="fa-brands fa-facebook me-3"></i>Facebook</button type="button">
                        </div>
                        <p class="text-center">Already have an account? <a href="<?= BASE_URL ?>public/login">Login Now</a></p>
                    </div>
                </form>
            </div>
        </div>


    </div>
    <script src="<?= BASE_URL ?>/public/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>/public/assets/awesome/js/all.min.js"></script>

</body>

</html>