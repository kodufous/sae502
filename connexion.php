<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support en ligne - Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navacceuil.php'; ?>

<div class="container py-2">
    <?php
    if (isset($_POST['connexion'])) {
        $login = $_POST['Login'] ?? '';
        $pwd   = $_POST['Psswrd'] ?? '';

        if (!empty($login) && !empty($pwd)) {
            
            if ($login === 'admin' && $pwd === 'admin') {
                $_SESSION['login'] = 'admin';
                header('Location: voirticketadmin.php');
                exit;
            }

            try {
                $pdo = new PDO('sqlite:dbticket.db');
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $stmt = $pdo->prepare('SELECT * FROM Utilisateur WHERE login = :login');
                $stmt->bindValue(':login', $login);
                $stmt->execute();
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user && password_verify($pwd, $user['psswrd'])) {
                    $_SESSION['id_utilisateur'] = $user['id_utilisateur'];
                    $_SESSION['login'] = $login;

         
                    if ($user['code'] == 1) {
                        header('Location: developpeur.php');
                        exit;
                    } elseif ($user['code'] == 0) {
                        header('Location: rapporteur.php');
                        exit;
                    } else {
                        echo '<div class="alert alert-warning">⚠️ Rôle inconnu.</div>';
                    }

                } else {
                    echo '<div class="alert alert-danger">❌ Le login ou le mot de passe est incorrect.</div>';
                }
            } catch (PDOException $e) {
                echo '<div class="alert alert-danger">❌ Erreur : ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
        } else {
            echo '<div class="alert alert-danger">⚠️ Le login et le mot de passe sont obligatoires.</div>';
        }
    }
    ?>   

    <h4>Connexion</h4>
    <form method="post">
        <label class="form-label">Login</label>
        <input type="text" class="form-control" name="Login" required>
        
        <label class="form-label">Mot de passe</label>
        <input type="password" class="form-control" name="Psswrd" required>
        
        <input type="submit" value="Connexion" class="btn btn-primary my-2" name="connexion">
    </form>
</div>

</body>
</html>
