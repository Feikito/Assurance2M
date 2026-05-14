<?php
session_start();
require_once 'includes/db.php'; // Connexion avec $conn (MySQLi)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mot_de_passe = trim($_POST['mot_de_passe']);

    // Préparez la requête pour récupérer le client
    $stmt = $conn->prepare("SELECT * FROM client WHERE e_mail_client = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result(); // Récupère le résultat de la requête

    if ($result && $result->num_rows === 1) {
        $client = $result->fetch_assoc();

        // Vérifiez le mot de passe
        if (password_verify($mot_de_passe, $client['mot_de_passe_client'])) {
            // Connexion réussie
            $_SESSION['id_client'] = $client['id_client'];
            $_SESSION['nom_client'] = $client['nom_client'];
            $_SESSION['prenom_client'] = $client['prenom_client'];
            $_SESSION['email_client'] = $client['e_mail_client'];
            $_SESSION['client_connecte'] = true;

            // Redirection vers le tableau de bord client
            header("Location: dashboard/client.php");
            exit();
        } else {
            // Mot de passe incorrect
            $_SESSION['erreur_login'] = "Mot de passe incorrect.";
        }
    } else {
        // Email non trouvé
        $_SESSION['erreur_login'] = "Adresse email non trouvée.";
    }

    // Redirection avec un message d'erreur
    header("Location: login.php?erreur=" . urlencode($_SESSION['erreur_login']));
    exit();
}
?>