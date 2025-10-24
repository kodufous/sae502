<?php
session_start();

try {
    $pdo = new PDO("sqlite:dbticket.db");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$utilisateurs = $pdo->query("
    SELECT id_utilisateur, prenom, nom, code, login 
    FROM Utilisateur 
    WHERE login != 'admin' 
    ORDER BY nom, prenom
")->fetchAll(PDO::FETCH_ASSOC);

$msg = $_GET['msg'] ?? "";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navadmin.php"; ?>

<div class="container py-5">
    <h4 class="text-center mb-4">👥 Gestion des utilisateurs</h4>

    <?php if ($msg): ?>
        <div class="alert alert-success text-center"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <?php if ($utilisateurs): ?>
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Prénom</th>
                    <th>Nom</th>
                    <th>Rôle</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($utilisateurs as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['id_utilisateur']) ?></td>
                        <td><?= htmlspecialchars($user['prenom']) ?></td>
                        <td><?= htmlspecialchars($user['nom']) ?></td>
                        <td><?= ($user['code'] == 1) ? "Développeur" : "Rapporteur" ?></td>
                        <td class="text-center">
                            <a href="modifier_utilisateur.php?id_utilisateur=<?= urlencode($user['id_utilisateur']) ?>"
                               class="btn btn-warning btn-sm">✏️ Modifier</a>
                            <a href="supprimer_utilisateur.php?id_utilisateur=<?= urlencode($user['id_utilisateur']) ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?')">
                               🗑 Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info text-center">Aucun utilisateur trouvé.</div>
    <?php endif; ?>
</div>
</body>
</html>
