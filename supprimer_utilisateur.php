<?php
session_start();

try {
    $pdo = new PDO("sqlite:dbticket.db");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}

if (isset($_GET['id_utilisateur']) && !empty($_GET['id_utilisateur'])) {
    $id_utilisateur = intval($_GET['id_utilisateur']);

    $stmt = $pdo->prepare("DELETE FROM Utilisateur WHERE id_utilisateur = :id_utilisateur");
    $stmt->bindValue(":id_utilisateur", $id_utilisateur, PDO::PARAM_INT);
    $supprime = $stmt->execute();

    if ($supprime) {
        header("Location: gestion_utilisateur.php?msg=Utilisateur supprimé avec succès");
        exit;
    } else {
        echo "❌ Erreur lors de la suppression.";
    }
} else {
    echo "⚠️ Aucun utilisateur spécifié.";
}
?>
