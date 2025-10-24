<?php
session_start();

try {
    $pdo = new PDO("sqlite:dbticket.db");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$message = "";
if (isset($_POST['ajouter_ticket'])) {
    $id_projet   = $_POST['id_projet'] ?? "";
    $description = trim($_POST['description'] ?? "");
    $etat        = $_POST['etat'] ?? "";
    $id_dev      = $_POST['id_dev'] ?? "";

    if ($id_projet && $description && $etat && $id_dev) {
        try {
                $stmt = $pdo->prepare("
                INSERT INTO Ticket (id_projet, description, etat_ticket, dev) 
                VALUES (:id_projet, :description, :etat_ticket, :dev)
            ");
           $stmt->execute([
                ":id_projet"   => $id_projet,
                ":description" => $description,
                ":etat_ticket" => $etat,
                ":dev"         => $id_dev
            ]);

            $message = '<div class="alert alert-success">✅ Ticket ajouté avec succès !</div>';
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Ajouter un ticket</title>
</head>
<body>
<?php include "navclient.php"; ?>

<div class="container py-5">
    <h4 class="text-center mb-4">Ajouter un ticket</h4>

    <?= $message ?>

    <form method="post">

          <div class="mb-3">
            <label class="form-label">Projet</label>
            <select name="id_projet" class="form-select" required>
                <option value="">-- Sélectionner un projet --</option>
                <?php
                $projets = $pdo->query("SELECT id_projet, nom_projet FROM Projet ORDER BY nom_projet");
                foreach ($projets as $proj) {
                    echo "<option value='{$proj['id_projet']}'>" . htmlspecialchars($proj['nom_projet']) . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">État du ticket</label>
            <select name="etat" class="form-select" required>
                <option value="">-- Sélectionner un état --</option>
                <option value="En cours">En cours</option>
                <option value="À suivre">À suivre</option>
                <option value="Terminé">Terminé</option>
            </select>
        </div>

       <div class="mb-3">
            <label class="form-label">Assigner à un développeur</label>
            <select name="id_dev" class="form-select" required>
                <option value="">-- Sélectionner un développeur --</option>
                <?php
                $devs = $pdo->query("SELECT id_utilisateur, prenom, nom FROM Utilisateur WHERE code = '1'");
                foreach ($devs as $dev) {
                    echo "<option value='{$dev['id_utilisateur']}'>" . htmlspecialchars($dev['prenom'] . " " . $dev['nom']) . "</option>";
                }
                ?>
            </select>
        </div>

       <div class="mb-3">
            <label class="form-label">Description du problème</label>
            <textarea name="description" class="form-control" rows="3" required></textarea>
        </div>

        <button type="submit" name="ajouter_ticket" class="btn btn-primary">Ajouter</button>
    </form>
</div>
</body>
</html>
