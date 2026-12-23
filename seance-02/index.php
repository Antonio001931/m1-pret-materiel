<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$stmt = $pdo->query("
    SELECT etat, COUNT(*) AS total
    FROM equipements
    GROUP BY etat
");
$statistiques = $stmt->fetchAll();
$totalEquipements = 0;
foreach ($statistiques as $statistique) {
    $totalEquipements += (int) $statistique['total'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord | Prêt de matériel</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
<?php require __DIR__ . '/inc/header.php'; ?>
<main class="container py-4">
    <h1 class="mb-4">Tableau de bord</h1>

    <div class="row g-3">

        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Total équipements</h5>
                    <p class="display-5 fw-bold">
                        <?= $totalEquipements ?>
                    </p>
                </div>
            </div>
        </div>
        <?php foreach ($statistiques as $statistique): ?>
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <?= e($statistique['etat']) ?>
                        </h5>
                        <p class="display-5 fw-bold">
                            <?= (int) $statistique['total'] ?>
                        </p>
                        <p class="text-muted mb-0">
                            équipement(s)
                        </p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
</body>
</html>
