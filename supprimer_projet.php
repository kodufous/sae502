<?php
session_start();
try {
    $pdo = new PDO("sqlite:dbticket.db");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if (isset($_GET['id_projet']) && !empty($_GET['id_projet'])) {
    $id_projet = intval($_GET['id_projet']); // sécurisation

    $stmt = $pdo->prepare("DELETE FROM Projet WHERE id_projet = :id_projet");
    $stmt->bindValue(':id_projet', $id_projet, PDO::PARAM_INT);
    $supprime = $stmt->execute();

    if ($supprime) {
        header("Location: voirprojet.php?msg=Projet supprimé avec succès");
        exit;
    } else {
        echo "❌ Erreur lors de la suppression du projet.";
    }
} else {
    echo "⚠️ Aucun projet spécifié.";
}
?>
