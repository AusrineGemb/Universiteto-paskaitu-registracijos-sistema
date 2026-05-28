<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <base href="<?=base_url()?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registracija</title>
    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.8/dist/lumen/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

<nav class="navbar navbar-expand-lg bg-primary mb-3" data-bs-theme="dark">
    <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarColor01">
            <ul class="navbar-nav me-auto">
                 <li class="nav-item">
                    <a class="nav-link <?= (is_controller('Informacija')) ? 'active' : '' ?>" href="<?= base_url('informacija') ?>">
                        Informacija
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (is_controller('Studentai')) ? 'active' : '' ?>" href="<?= base_url('studentai') ?>">
                        Studentai
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= (is_controller('Destytojai')) ? 'active' : '' ?>" href="<?= base_url('destytojai') ?>">
                        Dėstytojai
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= (is_controller('Paskaitos')) ? 'active' : '' ?>" href="<?= base_url('paskaitos') ?>">
                        Paskaitos
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= (is_controller('Registracija')) ? 'active' : '' ?>" href="<?= base_url('registracija') ?>">
                        Registracija
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- VS code autocomplete -->
<!-- a.nav-link*2 -->
 