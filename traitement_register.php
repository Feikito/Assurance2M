<?php
session_start();
require_once 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT); // Hachage du mot de passe
    $adresse = $_POST['adresse'];
    $date_inscription = date('Y-m-d');
    $statut = 'actif';

    try {
        // Vérifier si l'email existe déjà
        $stmt = $conn->prepare("SELECT COUNT(*) FROM client WHERE e_mail_client = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();

        if ($count > 0) {
            $_SESSION['error_register'] = "Un compte avec cet email existe déjà.";
            header("Location: register.php");
            exit();
        }

        // Insérer les données dans la table client
        $stmt = $conn->prepare("INSERT INTO client (nom_client, prenom_client, e_mail_client, téléphone_client, mot_de_passe_client, adresse_client, date_inscription_client, statut) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $nom, $prenom, $email, $telephone, $mot_de_passe, $adresse, $date_inscription, $statut);
        $stmt->execute();

        // Rediriger vers la page de connexion avec un message de succès
        $_SESSION['success_register'] = "Votre compte a été créé avec succès. Veuillez vous connecter.";
        header("Location: login.php");
        exit();
    } catch (Exception $e) {
        // En cas d'erreur, afficher un message
        $_SESSION['error_register'] = "Erreur lors de la création du compte : " . $e->getMessage();
        header("Location: register.php");
        exit();
    }
}
?>