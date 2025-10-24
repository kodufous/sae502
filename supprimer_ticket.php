<?php
session_start();

try {
    $pdo = new PDO("sqlite:dbticket.db");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if (isset($_GET['id_ticket']) && !empty($_GET['id_ticket'])) {
    $id_ticket = intval($_GET['id_ticket']); // sécurisation

    $stmt = $pdo->prepare("DELETE FROM Ticket WHERE id_ticket = :id_ticket");
    $stmt->bindValue(':id_ticket', $id_ticket, PDO::PARAM_INT);
    $supprime = $stmt->execute();

    if ($supprime) {
        header("Location: developpeur.php?msg=Ticket supprimé avec succès");
        exit;
    } else {
        echo "❌ Erreur lors de la suppression du ticket.";
    }
} else {
    echo "⚠️ Aucun ticket spécifié.";
}
?>
