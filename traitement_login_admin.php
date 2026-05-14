<?php
session_start();
require_once 'includes/db.php'; // Connexion avec $conn (MySQLi)

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $mot_de_passe = trim($_POST['mot_de_passe']);

    $stmt = $conn->prepare("SELECT * FROM administrateur WHERE e_mail_admin = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        if (password_verify($mot_de_passe, $admin['mot_de_passe_admin'])) {
            $_SESSION['admin_connecte'] = true;
            $_SESSION['id_admin'] = $admin['id_admin'];
            $_SESSION['nom_admin'] = $admin['nom_admin'];
            $_SESSION['prenom_admin'] = $admin['prenom_admin'];

            header("Location: dashboard/admin.php");
            exit();
        }
    }

    $_SESSION['erreur_login_admin'] = "Email ou mot de passe incorrect.";
    header("Location: login_admin.php?erreur=" . urlencode($_SESSION['erreur_login_admin']));
    exit();
}
?>
