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

$stmt = $pdo->prepare("SELECT * FROM Ticket WHERE id_ticket = :id_ticket");
$stmt->execute([":id_ticket" => $id_ticket]);
$ticket = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ticket) {
    die("❌ Ticket introuvable.");
}

$message = "";

if (isset($_POST['cloturer_ticket'])) {
    $description_fin = trim($_POST['description_fin'] ?? "");

    if ($description_fin) {
        try {
            $stmt = $pdo->prepare("
                UPDATE Ticket
                SET etat_ticket = :etat, description_fin = :desc_fin
                WHERE id_ticket = :id_ticket
            ");
            $stmt->execute([
                ":etat" => "Clôturé",
                ":desc_fin" => $description_fin,
                ":id_ticket" => $id_ticket
            ]);

            header("Location: developpeur.php?msg=Ticket clôturé avec succès");
            exit;
        } catch (Exception $e) {
            $message = '<div class="alert alert-danger">❌ Erreur : ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    } else {
        $message = '<div class="alert alert-warning">⚠️ Merci de renseigner une description de clôture.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Clôturer un ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include "navdeveloppeur.php"; ?>

<div class="container py-5">
    <h4 class="text-center mb-4">✅ Clôturer le ticket #<?= htmlspecialchars($ticket['id_ticket']) ?></h4>

    <?= $message ?>

    <div class="card shadow-sm p-4">
        <p><strong>Projet :</strong> <?= htmlspecialchars($ticket['id_projet']) ?></p>
        <p><strong>Description initiale :</strong><br><?= nl2br(htmlspecialchars($ticket['description'])) ?></p>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Description de clôture</label>
                <textarea name="description_fin" class="form-control" rows="4" required></textarea>
            </div>
            <button type="submit" name="cloturer_ticket" class="btn btn-success">✅ Clôturer</button>
            <a href="developpeur.php" class="btn btn-secondary">⬅ Retour</a>
        </form>
    </div>
</div>
</body>
</html>
