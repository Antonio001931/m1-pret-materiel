<?php
      
            require __DIR__ . '/inc/db.php';
    $pdo = connecter();
    $q = trim($_GET['q'] ?? '');
  $stmt = $pdo->prepare("
    SELECT *
    FROM equipements
    WHERE designation LIKE ?
    ORDER BY reference
");
$stmt->execute(['%' . $q . '%']);
$equipements = $stmt->fetchAll();
     $titrePage = 'Liste des équipements';
     $pageActive = 'liste';

require __DIR__ . '/inc/header.php';
       ?>

  <main class="container my-2">
     <form method="GET" action="liste.php" class="mb-3">
    <div class="input-group">
        <input
            type="text"
            name="q"
            class="form-control"
            placeholder="Rechercher par désignation..."
            value="<?= e($q) ?>"
        >
        <button type="submit" class="btn btn-primary">
            Rechercher
        </button>
    </div>
</form>
    <h2 class="mb-3">Équipements</h2>
    <div class="table-responsive">
      <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
        </tr>
      </thead>
  <tbody>   
<?php if (empty($equipements)): ?>

    <tr>
        <td colspan="3" class="text-center">
            Aucun équipement
        </td>
    </tr>
<?php else: ?>

 <?php foreach ($equipements as $eq): ?>
    <tr>
      <td><?= e($eq['reference']) ?></td>
      <td><?= e($eq['designation']) ?></td>
     <td>
    <?php
    $couleur = match ($eq['etat']) {
        'Disponible' => 'text-bg-success',
        'Prêté' => 'text-bg-warning',
        'En panne' => 'text-bg-danger',
        default => 'text-bg-secondary'
    };
    ?>

    <span class="badge <?= $couleur ?>">
        <?= e($eq['etat']) ?>
    </span>
</td>
      <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
    </tr>
  <?php endforeach; ?>
<?php endif; ?>
      
      </tbody>
    </table>

    </div>
    
    
</main>

 <?php require __DIR__ . '/inc/footer.php'; ?>
</body>
</html>