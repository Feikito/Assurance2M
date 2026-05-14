<?php
session_start();
require_once '../includes/db.php';

// 🔒 Vérifie si admin est connecté
if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: ../login_admin.php');
    exit();
}

// Vérifie ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("❌ ID client non fourni.");
}

$id_client = intval($_GET['id']);

// 🔄 Réactivation du client
$query = $conn->prepare("UPDATE client SET statut = 'actif' WHERE id_client = ?");
$query->bind_param("i", $id_client);

if ($query->execute()) {
    header("Location: liste_clients.php");
    exit();
} else {
    die("❌ Erreur lors de l'activation du client.");
}
?>
