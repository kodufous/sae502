<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Mes Projets</title>
</head>
<body>
<?php include 'navclient.php'; ?>

<div class="container py-5">
    <h4 class="text-center mb-4">📂 Tous les projets</h4>

    <!-- Formulaire de recherche -->
    <form class="d-flex justify-content-center mb-4" method="get">
        <div class="input-group w-50">
            <input type="text" name="recherche" class="form-control"
                   placeholder="Rechercher un projet..."
                   value="<?= htmlspecialchars($_GET['recherche'] ?? '') ?>">
            <button class="btn btn-primary" type="submit">🔍 Rechercher</button>
        </div>
    </form>

    <?php
     $pdo = new SQLite3('dbticket.db'); 

     $recherche = isset($_GET['recherche']) ? trim($_GET['recherche']) : '';
    if (!empty($recherche)) {
        $stmt = $pdo->prepare('SELECT id_projet, nom_projet, description FROM Projet WHERE nom_projet LIKE :rech');
        $stmt->bindValue(':rech', '%' . $recherche . '%', SQLITE3_TEXT);
        $results = $stmt->execute();
    } else {
        $results = $pdo->query('SELECT id_projet, nom_projet, description FROM Projet');
    }
    ?>

    <div class="row row-cols-1 row-cols-md-2 g-4">
        <?php while ($row = $results->fetchArray(SQLITE3_ASSOC)): ?>
            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title text-primary">
                            <?= htmlspecialchars($row['nom_projet']) ?>
                        </h5>
                        <p class="card-text">
                            <?= htmlspecialchars($row['description']) ?>
                        </p>
                        <a href="modifier_projet.php?id_projet=<?= $row['id_projet'] ?>" class="btn btn-warning me-2">
                            ✏️ Modifier
                        </a>
                        <a href="supprimer_projet.php?id_projet=<?= $row['id_projet'] ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('Voulez-vous vraiment supprimer ce projet ?');">
                           🗑 Supprimer
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
