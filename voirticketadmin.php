<?php
session_start();

try {
    $pdo = new PDO("sqlite:dbticket.db");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$filtre_projet = $_GET['projet'] ?? '';
$filtre_dev    = $_GET['dev'] ?? '';

$projets = $pdo->query("SELECT id_projet, nom_projet FROM Projet ORDER BY nom_projet")->fetchAll(PDO::FETCH_ASSOC);
$devs    = $pdo->query("SELECT id_utilisateur, prenom, nom FROM Utilisateur WHERE code = 1 ORDER BY prenom")->fetchAll(PDO::FETCH_ASSOC);

$sql = "
    SELECT t.id_ticket, t.description, t.etat_ticket,
           p.nom_projet,
           u.prenom, u.nom
    FROM Ticket t
    JOIN Projet p ON t.id_projet = p.id_projet
    JOIN Utilisateur u ON t.dev = u.id_utilisateur
    WHERE 1=1
";
$params = [];

if ($filtre_projet !== '') {
    $sql .= " AND t.id_projet = :projet";
    $params[':projet'] = $filtre_projet;
}

if ($filtre_dev !== '') {
    $sql .= " AND t.dev = :dev";
    $params[':dev'] = $filtre_dev;
}

$sql .= " ORDER BY t.id_ticket DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navadmin.php'; ?>

<div class="container py-5">
    <h4 class="text-center mb-4">🎫 Tous les tickets</h4>

    <form method="get" class="row g-3 mb-4">
        <div class="col-md-6">
            <select name="projet" class="form-select">
                <option value="">-- Tous les projets --</option>
                <?php foreach ($projets as $proj): ?>
                    <option value="<?= htmlspecialchars($proj['id_projet']) ?>"
                        <?= ($filtre_projet == $proj['id_projet']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($proj['nom_projet']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-6">
            <select name="dev" class="form-select">
                <option value="">-- Tous les développeurs --</option>
                <?php foreach ($devs as $dev): ?>
                    <option value="<?= htmlspecialchars($dev['id_utilisateur']) ?>"
                        <?= ($filtre_dev == $dev['id_utilisateur']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($dev['prenom'] . " " . $dev['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary w-100">🔍 Rechercher</button>
        </div>
    </form>

    <div class="row row-cols-1 row-cols-md-2 g-4">
        <?php if ($tickets): ?>
            <?php foreach ($tickets as $ticket): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><?= htmlspecialchars($ticket['nom_projet']) ?></h5>
                            <p><strong>Assigné à :</strong>
                                <?= htmlspecialchars($ticket['prenom'] . " " . $ticket['nom']) ?>
                            </p>
                            <p><strong>État :</strong> <?= htmlspecialchars($ticket['etat_ticket']) ?></p>
                            <p><?= nl2br(htmlspecialchars($ticket['description'])) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">Aucun ticket trouvé pour ces filtres.</div>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
