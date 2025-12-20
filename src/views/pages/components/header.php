<?php
?>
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
                    <?php if (!$homeData->isLogged()):  ?>
                    <li class="nav-item">
                        <a class="nav-link active btn btn-outlined-primary" aria-current="page" href="<?= BASE_URL ?>public/login">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active btn btn-primary" aria-current="page" href="<?= BASE_URL ?>public/signup">Signup in</a>
                    </li>
                    <?php else:  ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <?= $homeData->getUserName() ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>public/home"><i class="fa-regular fa-house me-2"></i>Home</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>public/profile"><i class="fa-regular fa-user me-2"></i>Profile</a>
                            </li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>public/contacts"><i
                                        class="fa-regular fa-address-book me-2"></i>Contacts</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>public/logout"><i
                                        class="fa-solid fa-arrow-right-from-bracket me-2"></i>Log out</a></li>
                        </ul>
                    </li>
                    <?php endif ?>
                </ul>
            </div>
        </div>
    </nav>