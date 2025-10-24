<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Créer un projet</title>
</head>
<body>
<?php include 'navclient.php'; ?>

<div class="container py-3">
    <h4 class="text-center mb-4">Créer un projet</h4>

    <?php
    if (isset($_POST['creer'])) {
        $nom_projet = trim($_POST['nom_projet']);
        $description = trim($_POST['description']);

        if (!empty($nom_projet) && !empty($description)) {
            try {
                $pdo = new PDO('sqlite:dbticket.db');
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $statement = $pdo->prepare('INSERT INTO Projet (nom_projet, description) VALUES (:nom_projet, :description)');
                $statement->bindValue(':nom_projet', $nom_projet);
                $statement->bindValue(':description', $description);
                $statement->execute();

                echo '<div class="alert alert-success">Projet créé avec succès !</div>';

            } catch (PDOException $e) {
                echo '<div class="alert alert-danger">Erreur : ' . $e->getMessage() . '</div>';
            }
        } else {
            echo '<div class="alert alert-danger">Veuillez remplir tous les champs</div>';
        }
    }
    ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Nom du projet</label>
            <input type="text" class="form-control" name="nom_projet" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="4" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary" name="creer">Créer le projet</button>
    </form>
</div>
</body>
</html>









