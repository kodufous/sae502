<?php
session_start();

try {
    $pdo = new PDO("sqlite:dbticket.db");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$id = $_GET['id_utilisateur'] ?? null;
if (!$id) {
    header("Location: liste_utilisateurs.php?msg=Aucun utilisateur sélectionné");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM Utilisateur WHERE id_utilisateur = :id AND login != 'admin'");
$stmt->execute([':id' => $id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: liste_utilisateurs.php?msg=Utilisateur introuvable");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = trim($_POST['prenom'] ?? '');
    $nom    = trim($_POST['nom'] ?? '');
    $code   = $_POST['code'] ?? '';

    if ($prenom && $nom && ($code === "0" || $code === "1")) {
        $update = $pdo->prepare("UPDATE Utilisateur 
                                 SET prenom = :prenom, nom = :nom, code = :code 
                                 WHERE id_utilisateur = :id");
        $update->execute([
            ':prenom' => $prenom,
            ':nom'    => $nom,
            ':code'   => $code,
            ':id'     => $id
        ]);

        header("Location: gestion_utilisateur.php?msg=Utilisateur modifié avec succès");
        exit;
    } else {
        $error = "Veuillez remplir tous les champs correctement.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navadmin.php"; ?>

<div class="container py-5">
    <h4 class="mb-4">✏️ Modifier l’utilisateur</h4>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="border p-4 rounded bg-light shadow-sm">
        <div class="mb-3">
            <label class="form-label">Prénom</label>
            <input type="text" name="prenom" class="form-control" 
                   value="<?= htmlspecialchars($user['prenom']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" 
                   value="<?= htmlspecialchars($user['nom']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Rôle</label>
            <select name="code" class="form-select" required>
                <option value="1" <?= ($user['code'] == 1) ? 'selected' : '' ?>>Développeur</option>
                <option value="0" <?= ($user['code'] == 0) ? 'selected' : '' ?>>Rapporteur</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">✅ Enregistrer</button>
        <a href="gestion_utilisateur.php" class="btn btn-secondary">↩ Retour</a>
    </form>
</div>
</body>
</html>
