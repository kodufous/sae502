<?php
try {
    $pdo = new PDO("sqlite:dbticket.db");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Tickets par développeur
    $devData = $pdo->query("
        SELECT u.login AS utilisateur, COUNT(t.id_ticket) AS total
        FROM Ticket t
        JOIN Utilisateur u ON t.dev = u.id_utilisateur
        GROUP BY u.login
    ")->fetchAll(PDO::FETCH_ASSOC);

    $devLabels = array_column($devData, 'utilisateur');
    $devValues = array_map('intval', array_column($devData, 'total'));

    // Tickets par projet
    $projData = $pdo->query("
        SELECT p.nom_projet AS projet, COUNT(t.id_ticket) AS total
        FROM Ticket t
        JOIN Projet p ON t.id_projet = p.id_projet
        GROUP BY p.nom_projet
    ")->fetchAll(PDO::FETCH_ASSOC);

    $projLabels = array_column($projData, 'projet');
    $projValues = array_map('intval', array_column($projData, 'total'));

    function colors($n) {
        $c = [];
        for($i=0;$i<$n;$i++) $c[] = "hsl(".($i*360/$n).",70%,50%)";
        return $c;
    }

    $devColors = colors(count($devLabels));
    $projColors = colors(count($projLabels));

} catch (Exception $e) { die("Erreur : ".$e->getMessage()); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mes tickets</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
.chart-container {
    width: 500px;
    height: 300px;
    margin: 0 auto 20px;
}
</style>
</head>
<body>
<?php include 'navadmin.php'; ?>

<div class="container py-5">
    <h4 class="text-center mb-4">Mes graphiques</h4>

    <div class="chart-container">
        <canvas id="barChart"></canvas>
    </div>
    <div class="chart-container">
        <canvas id="pieChart"></canvas>
    </div>
</div>

<script>
new Chart(document.getElementById('barChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($devLabels) ?>,
        datasets: [{ data: <?= json_encode($devValues) ?>, backgroundColor: <?= json_encode($devColors) ?> }]
    },
    options: { responsive:true, maintainAspectRatio: false, scales:{ y:{ beginAtZero:true } } }
});

new Chart(document.getElementById('pieChart').getContext('2d'), {
    type: 'pie',
    data: {
        labels: <?= json_encode($projLabels) ?>,
        datasets: [{ data: <?= json_encode($projValues) ?>, backgroundColor: <?= json_encode($projColors) ?> }]
    },
    options: { responsive:true, maintainAspectRatio: false }
});
</script>
</body>
</html>
