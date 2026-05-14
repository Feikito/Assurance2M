<?php
session_start();
require_once '../includes/db.php';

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
    <title>Gestion des Paiements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>
<div class="mb-3 text-end">
    <a href="exporter_paiements.php" class="btn btn-outline-success">📄 Exporter Paiements en PDF</a>
</div>

<div class="d-flex" id="wrapper">
    <?php include 'sidebar.php'; ?>

    <div id="page-content-wrapper">
        <div class="container-fluid p-4">
            <h2 class="mb-4">💳 Liste des Paiements</h2>

            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Client</th>
                        <th>Contrat</th>
                        <th>Date Paiement</th>
                        <th>Montant</th>
                        <th>Mode de Paiement</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = $conn->query("
                        SELECT paiement.*, client.nom_client, client.prenom_client, contrat.numero_contrat
                        FROM paiement
                        JOIN contrat ON paiement.id_contrat = contrat.id_contrat
                        JOIN client ON contrat.id_client = client.id_client
                    ");

                    while ($paiement = $query->fetch_assoc()) {
                        echo "<tr>
                            <td>" . htmlspecialchars($paiement['prenom_client']) . " " . htmlspecialchars($paiement['nom_client']) . "</td>
                            <td>" . htmlspecialchars($paiement['numero_contrat']) . "</td>
                            <td>" . htmlspecialchars($paiement['date_paiement']) . "</td>
                            <td>" . htmlspecialchars($paiement['montant_paiement']) . " MAD</td>
                            <td>" . htmlspecialchars($paiement['mode']) . "</td>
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
