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
        .rows-border tr:last-child td {
            border-bottom: none !important;
        }
    </style>
</head>

<body>
    <?php require_once __DIR__ . "/components/header.php"; ?>
    <main class="container-fluid">
        <h1>My Contacts</h1>
        <div class="d-flex justify-content-between align-items-center">
            <p>You can see all your contacts here.</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#formModal">Add contact</button>
        </div>

        <div class="p-2 border border-white border-opacity-25 rounded">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">Nom</th>
                        <th scope="col">Téléphone</th>
                        <th scope="col">E-mail</th>
                        <th scope="col">Adresse</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody class="rows-border">
                    <tr>
                        <td>My friend</td>
                        <td>xxxxxxxx</td>
                        <td>test@test.co,</td>
                        <td>Youcode yy</td>
                        <td>
                            <button class="btn btn-sm btn-outline-warning"><i
                                    class="fa-regular fa-pen-to-square"></i></button>
                            <button class="btn btn-sm btn-outline-danger"><i
                                    class="fa-regular fa-trash-can"></i></button>
                        </td>
                    </tr>

                    <tr>
                        <td>My friend</td>
                        <td>xxxxxxxx</td>
                        <td>test@test.co,</td>
                        <td>Youcode yy</td>
                        <td>
                            <button class="btn btn-sm btn-outline-warning"><i
                                    class="fa-regular fa-pen-to-square"></i></button>
                            <button class="btn btn-sm btn-outline-danger"><i
                                    class="fa-regular fa-trash-can"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </main>

    <!-- formulair modal -->
    <div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="formModalLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post">
                        <div class="form-group">
                            <label for="fname">Full Name(*)</label>
                            <input name="fname" class="form-control" type="text" placeholder="enter a name">
                        </div>
                        <div class="form-group">
                            <label for="fphone">Phone</label>
                            <input name="fphone" type="text" class="form-control" placeholder="06000000">
                        </div>

                        <div class="form-group">
                            <label for="femail">Email(*)</label>
                            <input name="femail" type="email" class="form-control" placeholder="test@domain.com">
                        </div>

                        <div class="form-group">
                            <label for="fadress">Adresse</label>
                            <input name="fadress" type="text" class="form-control" placeholder="Qr essalam">
                        </div>
                    </form>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div>
            </div>
        </div>
    </div>
    <script src="<?= BASE_URL ?>public/assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>public/assets/awesome/js/all.min.js"></script>
    <script>

    </script>
</body>

</html>