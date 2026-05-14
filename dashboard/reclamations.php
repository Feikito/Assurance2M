<?php
session_start();
require_once '../includes/db.php';

// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: ../login_admin.php');
    exit();
}

$nom_admin = $_SESSION['nom_admin'];
$prenom_admin = $_SESSION['prenom_admin'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Réclamations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<div class="d-flex" id="wrapper">
    <?php include 'sidebar.php'; ?>

    <div id="page-content-wrapper">
        <div class="container-fluid p-4">
            <h2 class="mb-4">✉️ Liste des Réclamations</h2>

            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Client</th>
                        <th>Objet</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $query = $conn->query("
                        SELECT reclamation.*, client.nom_client, client.prenom_client
                        FROM reclamation
                        JOIN client ON reclamation.id_client = client.id_client
                    ");

                    while ($reclamation = $query->fetch_assoc()) {
                        echo "<tr>
                            <td>" . htmlspecialchars($reclamation['prenom_client'], ENT_QUOTES, 'UTF-8') . " " . htmlspecialchars($reclamation['nom_client'], ENT_QUOTES, 'UTF-8') . "</td>
                            <td>" . htmlspecialchars($reclamation['objet'], ENT_QUOTES, 'UTF-8') . "</td>
                            <td>" . nl2br(htmlspecialchars($reclamation['message'], ENT_QUOTES, 'UTF-8')) . "</td>
                            <td>" . htmlspecialchars($reclamation['date'], ENT_QUOTES, 'UTF-8') . "</td>
                            <td>
                                <a href='repondre_reclamation.php?id=" . htmlspecialchars($reclamation['id_reclamation'], ENT_QUOTES, 'UTF-8') . "' class='btn btn-warning btn-sm'>Répondre</a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>