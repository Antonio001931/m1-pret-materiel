
    <?php
    
      require __DIR__ . '/inc/db.php';
      $titrePage = 'Nouveau prêt';
    $pageActive = 'formulaire';
     require __DIR__ . '/inc/header.php';
    $pdo = connecter();
     $equipements = $pdo->query("
    SELECT *
    FROM equipements
    WHERE etat = 'Disponible'
    ORDER BY reference
")->fetchAll();
     $equipementSelectionne = (int) ($_GET['equipement'] ?? 0);
       ?>
       <?php
        $emprunteur = '';
        $email = '';
        $dateSortie = '';
        $dateRetour = '';
       $equipementId = (int) ($_POST['equipement'] ?? 0);
        $equipementId = $equipementSelectionne;
       
        $erreurs = [];
  

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $dateSortie = $_POST['date_sortie'] ?? '';
    $dateRetour = $_POST['date_retour_prevue'] ?? '';
   $equipementId = (int) ($_POST['equipement_id'] ?? 0);
    if ($emprunteur === '') {
        $erreurs[] = "Le nom est obligatoire.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }
    if ($dateSortie === '' || $dateRetour === '') {
        $erreurs[] = "Les deux dates sont obligatoires.";
    }
    if ($dateSortie !== '' && $dateRetour !== '' && $dateRetour < $dateSortie) {
        $erreurs[] = "La date de retour doit être après la date de sortie.";
    }
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM equipements
         WHERE id = ? AND etat = 'Disponible'"
    );

    $stmt->execute([$equipementId]);

    if ($stmt->fetchColumn() == 0) {
        $erreurs[] = "L'équipement n'est pas disponible.";
    }
    if (empty($erreurs)) {
    try {
        
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            INSERT INTO prets (
                emprunteur,
                email,
                equipement_id,
                date_sortie,
                date_retour_prevue,
                remarques
            ) VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $emprunteur,
            $email,
            $equipementId,
            $dateSortie,
            $dateRetour,
            $remarques
        ]);
        $stmt = $pdo->prepare("
            UPDATE equipements
            SET etat = 'Prêté'
            WHERE id = ?
        ");

        $stmt->execute([$equipementId]);

        $pdo->commit();

       header('Location: detail.php?id=' . $equipementId);
       exit;

    } catch (PDOException $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $erreurs[] = "Erreur lors de l'enregistrement du prêt.";
    }
} 
}
?>       
<?php if (!empty($erreurs)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
  <main class="container ">
    <h2>Nouveau prêt</h2>
<form action="formulaire.php" method="post">

  <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
  <input type="text" id="emprunteur" name="emprunteur" value="<?= e($emprunteur) ?>" class="form-control" >

  <label for="email" class="form-label">E-mail</label>
  <input type="email" id="email" name="email" value="<?= e($email) ?>" class="form-control" >

  <label for="equipement_id">Équipement</label>

<select name="equipement_id" id="equipement_id" class="form-select">
    <option value="">-- Choisir un équipement --</option>

   <?php foreach ($equipements as $eq): ?>
    <option
        value="<?= (int) $eq['id'] ?>"
        <?= $equipementId === (int) $eq['id'] ? 'selected' : '' ?>
     >
        <?= e($eq['reference']) ?> -
        <?= e($eq['designation']) ?>
    </option>
<?php endforeach; ?>
</select>
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="date_sortie" class="form-label">
            Date de sortie
        </label>
        <input type="date" id="date_sortie"
               name="date_sortie"
               class="form-control"
               value="<?= e($dateSortie) ?>" >
          </div>   
        <div class="col-md-6 mb-3">
        <label for="date_retour" class="form-label">
            Retour prévu
        </label>
        <input type="date" id="date_retour_prevue"
               name="date_retour_prevue"
               class="form-control"
               value="<?= e($dateRetour) ?>" >
    </div>
</div>
  <label for="remarques" class="form-label">Remarques</label>
  <textarea id="remarques" name="remarques" rows="3" class="form-control"></textarea>
<div class="d-grid gap-2">
  <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
  </div>
</form>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
</body>
</html>