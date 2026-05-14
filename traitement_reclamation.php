<?php
session_start();
include 'includes/db.php';

// Vérifier si client connecté
if (!isset($_SESSION['client_connecte']) || $_SESSION['client_connecte'] !== true) {
    header('Location: login.php');
    exit();
}

// Vérifier que le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $objet = $_POST['objet']; // Pas de htmlspecialchars ici
    $message = $_POST['message']; // Pas de htmlspecialchars ici
    $id_client = $_SESSION['id_client'];
    $date_reclamation = date('Y-m-d'); // Date du jour

    // Gestion du fichier joint
    $chemin_fichier = null; // Par défaut

    if (!empty($_FILES['fichier']['name'])) {
        $dossier_uploads = 'uploads/';
        $nom_fichier = time() . '_' . basename($_FILES['fichier']['name']);
        $chemin_cible = $dossier_uploads . $nom_fichier;

        // Vérifier le type MIME du fichier (sécurité)
        $extensions_autorisees = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];
        $extension = strtolower(pathinfo($nom_fichier, PATHINFO_EXTENSION));

        if (in_array($extension, $extensions_autorisees)) {
            if (move_uploaded_file($_FILES['fichier']['tmp_name'], $chemin_cible)) {
                $chemin_fichier = $chemin_cible;
            } else {
                $_SESSION['erreur_reclamation'] = "Erreur lors de l'upload du fichier.";
                header('Location: reclamation.php');
                exit();
            }
        } else {
            $_SESSION['erreur_reclamation'] = "Type de fichier non autorisé.";
            header('Location: reclamation.php');
            exit();
        }
    }

    try {
        // Insérer la réclamation dans la base de données
        $stmt = $conn->prepare("INSERT INTO reclamation (objet, message, date, id_client, fichier, id_admin) VALUES (?, ?, ?, ?, ?, NULL)");
        $stmt->bind_param("sssis", $objet, $message, $date_reclamation, $id_client, $chemin_fichier);
        $stmt->execute();

        // ✅ Réclamation enregistrée
        $_SESSION['success_reclamation'] = "Votre réclamation a été déposée avec succès.";
        header('Location: dashboard/client.php');
        exit();

    } catch (mysqli_sql_exception $e) {
        echo 'Erreur SQL : ' . $e->getMessage();
        exit();
    }
} else {
    header('Location: reclamation.php');
    exit();
}
?>