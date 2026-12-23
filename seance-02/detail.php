<?php
require __DIR__ . '/inc/db.php';
$id = (int) ($_GET['id'] ?? 0);
$pdo = connecter();
$stmt = $pdo->prepare("
    SELECT *
    FROM equipements
    WHERE id = ?
");
$stmt->execute([$id]);
$equipement = $stmt->fetch();
if (!$equipement) {
    http_response_code(404);
    exit("Erreur 404 : équipement introuvable.");
}
$stmt = $pdo->prepare("
    SELECT *
    FROM prets
    WHERE equipement_id = ?
    ORDER BY date_sortie DESC
");
$stmt->execute([$id]);
$prets = $stmt->fetchAll();
$titrePage = 'Détail de l\'équipement';
$pageActive = 'detail';
require __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
<a href="liste.php" class="text-decoration-none">
    ← Retour à la liste
</a>
<div class="card my-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="card-title">
               <?= e($equipement['reference']) ?> ·
               <?= e($equipement['designation']) ?>
</h4>
            <span class="badge text-bg-success">
                 <?= e($equipement['etat']) ?>
            </span>
        </div>
        <p class="card-text">
            Salle B12 · acheté en 2023
        </p>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
    <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>"
       class="btn btn-primary">
        Emprunter
    </a>
<?php endif; ?>
    </div>
</div>
<h4 class="mt-4">Historique des prêts</h4>
<ul class="list-group">
    <?php foreach ($prets as $pret): ?>
        <li class="list-group-item">
            <?= e($pret['emprunteur']) ?> ·
            <?= e($pret['date_sortie']) ?> →
            <?= e($pret['date_retour_prevue']) ?>
            <?php if (!empty($pret['date_retour_effective'])): ?>
                · Retour effectif :
                <?= e($pret['date_retour_effective']) ?>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>  
</main>
 <?php require __DIR__ . '/inc/footer.php'; ?>
</body>
</html>