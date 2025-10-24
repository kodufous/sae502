<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Support en ligne</title>
</head>
<body>
<?php include 'nav.php'; ?>
<div class="container py-3">
    <h4>Créer un compte</h4>

    <?php
    if (isset($_POST['ajouter'])) {
        $prenom = trim($_POST['prenom'] ?? '');
        $nom = trim($_POST['nom'] ?? '');
        $login = trim($_POST['login'] ?? '');
        $pwd = $_POST['psswrd'] ?? '';
        $code_input = $_POST['code'] ?? '';

        if (!empty($login) && !empty($pwd) && !empty($nom) && !empty($prenom) && !empty($code_input)) {

           
            if ($code_input == 1213) {
                $role = "développeur";
                $code = 1;
            } elseif ($code_input == 1214) {
                $role = "rapporteur";
                $code = 0;
            } else {
                echo '<div class="alert alert-danger">Code incorrect !</div>';
                exit;
            }

            try {
                $pdo = new PDO('sqlite:dbticket.db');
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

              
                $check = $pdo->prepare('SELECT COUNT(*) FROM Utilisateur WHERE login = :login');
                $check->bindValue(':login', $login);
                $check->execute();
                $ex = $check->fetchColumn();

                if ($ex > 0) {
                    echo '<div class="alert alert-warning">Ce login existe déjà. Choisissez-en un autre.</div>';
                } else {
                    $hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);

                    $statement = $pdo->prepare('INSERT INTO Utilisateur (login, psswrd, prenom, nom, code) 
                                                VALUES (:login, :psswrd, :prenom, :nom, :code)');
                    $statement->bindValue(':login', $login);
                    $statement->bindValue(':psswrd', $hashedPwd);
                    $statement->bindValue(':prenom', $prenom);
                    $statement->bindValue(':nom', $nom);
                    $statement->bindValue(':code', $code, PDO::PARAM_INT);
                    $statement->execute();

                    echo '<div class="alert alert-success">Compte créé avec succès (rôle : ' . htmlspecialchars($role) . ').</div>';
                   
                }

            } catch (PDOException $e) {
                echo '<div class="alert alert-danger">Erreur : ' . htmlspecialchars($e->getMessage()) . '</div>';
            }

        } else {
            echo '<div class="alert alert-warning">Veuillez remplir tous les champs.</div>';
        }
    }
    ?>

    <form method="post">
        <label class="form-label">Prénom</label>
        <input type="text" class="form-control" name="prenom" required>

        <label class="form-label">Nom</label>
        <input type="text" class="form-control" name="nom" required>

        <label class="form-label">Login</label>
        <input type="text" class="form-control" name="login" required>

        <label class="form-label">Mot de passe</label>
        <input type="password" class="form-control" name="psswrd" required>

        <label class="form-label">Code</label>
        <input type="text" class="form-control" name="code" required>

        <input type="submit" value="Créer un compte" class="btn btn-primary my-2" name="ajouter">
    </form>
</div>
</body>
</html>
