<?php
session_start();
require_once '../includes/db.php';

// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: ../login_admin.php');
    exit();
}

// Vérifier que le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_reclamation = (int) $_POST['id_reclamation'];
    $reponse = $_POST['reponse']; // Pas de htmlspecialchars ici, encodage uniquement à l'affichage
    $id_admin = $_SESSION['id_admin'];

    try {
        // Mettre à jour la réclamation avec la réponse
        $stmt = $conn->prepare("UPDATE reclamation SET reponse = ?, id_admin = ?, notifie = 1 WHERE id_reclamation = ?");
        $stmt->bind_param("sii", $reponse, $id_admin, $id_reclamation);
        $stmt->execute();

        $_SESSION['success_reponse'] = "Réponse envoyée avec succès.";
        header('Location: gerer_reclamations.php');
        exit();
    } catch (mysqli_sql_exception $e) {
        $_SESSION['error_reponse'] = "Erreur lors de l'envoi de la réponse : " . $e->getMessage();
        header('Location: gerer_reclamations.php');
        exit();
    }
} else {
    header('Location: gerer_reclamations.php');
    exit();
}
?>