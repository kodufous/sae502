<?php
session_start();

try {
    $pdo = new PDO("sqlite:dbticket.db");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
if (!isset($_GET['id_ticket'])) {
    die("⚠️ Aucun ticket spécifié.");
}

$id_ticket = intval($_GET['id_ticket']);
$message = "";

$stmt = $pdo->prepare("SELECT * FROM Ticket WHERE id_ticket = :id_ticket");
$stmt->execute([":id_ticket" => $id_ticket]);
$ticket = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ticket) {
    die("❌ Ticket introuvable.");
}

if (isset($_POST['modifier_ticket'])) {
    $id_projet   = $_POST['id_projet'] ?? "";
    $description = trim($_POST['description'] ?? "");
    $etat        = $_POST['etat'] ?? "";
    $id_dev      = $_POST['id_dev'] ?? "";

    if ($id_projet && $description && $etat && $id_dev) {
        try {

            $stmt = $pdo->prepare("
                UPDATE Ticket 
                SET id_projet = :id_projet, description = :description, etat_ticket = :etat_ticket, dev = :dev 
                WHERE id_ticket = :id_ticket
            ");
            $stmt->execute([
                ":id_projet"   => $id_projet,
                ":description" => $description,
                ":etat_ticket" => $etat,
                ":dev"         => $id_dev,
                ":id_ticket"   => $id_ticket
            ]);

            header("Location: developpeur.php?msg=Ticket modifié avec succès");
            exit;

        } catch (Exception $e) {
            $message = '<div class="alert alert-danger">❌ Erreur : ' . $e->getMessage() . '</div>';
        }
    } else {
        $message = '<div class="alert alert-warning">⚠️ Merci de remplir tous les champs.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Modifier un ticket</title>
</head>
<body>
<?php include "navdeveloppeur.php"; ?>
<div class="container py-5">
    <h4 class="text-center mb-4">✏️ Modifier le ticket #<?= htmlspecialchars($ticket['id_ticket']) ?></h4>

    <?= $message ?>

    <form method="post">

       <div class="mb-3">
            <label class="form-label">Projet</label>
            <select name="id_projet" class="form-select" required>
                <option value="">-- Sélectionner un projet --</option>
                <?php
                $projets = $pdo->query("SELECT id_projet, nom_projet FROM Projet ORDER BY nom_projet");
                foreach ($projets as $proj) {
                    $selected = ($proj['id_projet'] == $ticket['id_projet']) ? "selected" : "";
                    echo "<option value='{$proj['id_projet']}' $selected>" . htmlspecialchars($proj['nom_projet']) . "</option>";
                }
                ?>
            </select>
        </div>

       <div class="mb-3">
            <label class="form-label">État du ticket</label>
            <select name="etat" class="form-select" required>
                <option value="En cours" <?= ($ticket['etat_ticket'] == "En cours") ? "selected" : "" ?>>En cours</option>
                <option value="À suivre" <?= ($ticket['etat_ticket'] == "À suivre") ? "selected" : "" ?>>À suivre</option>
                <option value="Terminé" <?= ($ticket['etat_ticket'] == "Terminé") ? "selected" : "" ?>>Terminé</option>
            </select>
        </div>

          <div class="mb-3">
            <label class="form-label">Assigner à un développeur</label>
            <select name="id_dev" class="form-select" required>
                <?php
                $devs = $pdo->query("SELECT id_utilisateur, prenom, nom FROM Utilisateur WHERE code = 1 ORDER BY prenom");
                foreach ($devs as $dev) {
                    $selected = ($dev['id_utilisateur'] == $ticket['dev']) ? "selected" : "";
                    echo "<option value='{$dev['id_utilisateur']}' $selected>" . htmlspecialchars($dev['prenom'] . " " . $dev['nom']) . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Description du problème</label>
            <textarea name="description" class="form-control" rows="3" required><?= htmlspecialchars($ticket['description']) ?></textarea>
        </div>

        <button type="submit" name="modifier_ticket" class="btn btn-warning">💾 Enregistrer les modifications</button>
        <a href="developpeur.php" class="btn btn-secondary">⬅ Retour</a>
    </form>
</div>
</body>
</html>
