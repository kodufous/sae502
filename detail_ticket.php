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

$stmt = $pdo->prepare("
    SELECT t.id_ticket, t.description, t.etat_ticket, 
           p.nom_projet, u.prenom, u.nom
    FROM Ticket t
    JOIN Projet p ON t.id_projet = p.id_projet
    JOIN Utilisateur u ON t.dev = u.id_utilisateur
    WHERE t.id_ticket = :id_ticket
");
$stmt->execute([':id_ticket' => $id_ticket]);
$ticket = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ticket) {
    die("❌ Ticket introuvable.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail du ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
    <h3>🎫 Ticket #<?= htmlspecialchars($ticket['id_ticket']) ?></h3>
    <p><strong>Projet :</strong> <?= htmlspecialchars($ticket['nom_projet']) ?></p>
    <p><strong>Description :</strong><br><?= nl2br(htmlspecialchars($ticket['description'])) ?></p>
    <p><strong>État :</strong> <?= htmlspecialchars($ticket['etat_ticket']) ?></p>
    <p><strong>Assigné à :</strong> <?= htmlspecialchars($ticket['prenom'] . " " . $ticket['nom']) ?></p>

    <div class="mt-4 d-flex gap-2">
        <a href="developpeur.php" class="btn btn-secondary">⬅ Retour</a>

        <a href="modifier_ticket.php?id_ticket=<?= $ticket['id_ticket'] ?>" 
           class="btn btn-warning">
           ✏️ Modifier
        </a>

        <a href="supprimer_ticket.php?id_ticket=<?= $ticket['id_ticket'] ?>" 
           class="btn btn-danger"
           onclick="return confirm('Voulez-vous vraiment supprimer ce ticket ?');">
           🗑 Supprimer
        </a>
    </div>
</body>
</html>
