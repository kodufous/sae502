<?php
session_start();

try {
    $pdo = new PDO("sqlite:dbticket.db");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if (!isset($_GET['id_projet'])) {
    die("⚠️ Aucun projet spécifié.");
}

$id_projet = intval($_GET['id_projet']);
$message = "";

$stmt = $pdo->prepare("SELECT * FROM Projet WHERE id_projet = :id_projet");
$stmt->execute([":id_projet" => $id_projet]);
$projet = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$projet) {
    die("❌ Projet introuvable.");
}

if (isset($_POST['modifier_projet'])) {
    $nom_projet   = trim($_POST['nom_projet'] ?? "");
    $description  = trim($_POST['description'] ?? "");

    if ($nom_projet && $description) {
        try {
            $stmt = $pdo->prepare("
                UPDATE Projet 
                SET nom_projet = :nom_projet, description = :description
                WHERE id_projet = :id_projet
            ");
            $stmt->execute([
                ":nom_projet"  => $nom_projet,
                ":description" => $description,
                ":id_projet"   => $id_projet
            ]);

            $message = '<div class="alert alert-success">✅ Projet modifié avec succès !</div>';

            $projet['nom_projet'] = $nom_projet;
            $projet['description'] = $description;
        } catch (Exception $e) {
            $message = '<div class="alert alert-danger">❌ Erreur : ' . $e->getMessage() . '</div>';
        }
    } else {
        $message = '<div class="alert alert-warning">⚠️ Merci de remplir tous les champs.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un projet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <h4 class="text-center mb-4">✏️ Modifier le projet #<?= htmlspecialchars($projet['id_projet']) ?></h4>

    <?= $message ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Nom du projet</label>
            <input type="text" name="nom_projet" class="form-control" 
                   value="<?= htmlspecialchars($projet['nom_projet']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($projet['description']) ?></textarea>
        </div>

        <button type="submit" name="modifier_projet" class="btn btn-primary">💾 Enregistrer les modifications</button>
        <a href="voirprojet.php" class="btn btn-secondary">⬅ Retour</a>
    </form>
</div>
</body>
</html>
