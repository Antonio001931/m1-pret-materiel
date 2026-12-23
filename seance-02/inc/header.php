<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <title><?= e($titrePage) ?> | Prêt de matériel</title>
</head>
<body>
<header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">

            <a class="navbar-brand" href="#">
                Prêt de matériel
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNavDropdown"
                    aria-controls="navbarNavDropdown"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">

                    <li class="nav-item">
                        <a class="nav-link <?= $pageActive === 'accueil' ? 'active' : '' ?>"
                           href="index.php">
                            Accueil
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $pageActive === 'liste' ? 'active' : '' ?>"
                           href="liste.php">
                            Équipements
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $pageActive === 'formulaire' ? 'active' : '' ?>"
                           href="formulaire.php">
                            Nouveau prêt
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
</header>


