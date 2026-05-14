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
    <title>Gestion des Contrats</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>
<div class="mb-3 text-end">
    <a href="exporter_contrats.php" class="btn btn-outline-primary">📄 Exporter en PDF</a>
</div>

<div class="d-flex" id="wrapper">
    <?php include 'sidebar.php'; ?>

    <div id="page-content-wrapper">
        <div class="container-fluid p-4">
            <h2 class="mb-4">📄 Liste des Contrats</h2>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Numéro Contrat</th>
                        <th>Client</th>
                        <th>Type Assurance</th>
                        <th>Date Début</th>
                        <th>Date Fin</th>
                        <th>Montant</th>
                        <th>État</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = $conn->query("
                        SELECT contrat.*, client.nom_client, client.prenom_client, type_assurance.libelle 
                        FROM contrat
                        JOIN client ON contrat.id_client = client.id_client
                        JOIN type_assurance ON contrat.id_type_assurance = type_assurance.id_type_assurance
                    ");

                    $today = date('Y-m-d');
                    while ($row = $query->fetch_assoc()) {
                        $etat = $row['etat'];
                        $date_fin = $row['date_fin'];
                        $id_contrat = $row['id_contrat'];

                        // Mise à jour automatique si expiré
                        if ($etat === 'Actif' && $date_fin < $today) {
                            $update = $conn->prepare("UPDATE contrat SET etat = 'Expiré' WHERE id_contrat = ?");
                            $update->bind_param("i", $id_contrat);
                            $update->execute();
                            $update->close();
                            $etat = 'Expiré';
                        }

                        // Badge couleur selon l'état
                        if ($etat === 'Actif') {
                            $badge = "<span class='badge bg-success'>Actif</span>";
                        } elseif ($etat === 'Expiré') {
                            $badge = "<span class='badge bg-danger'>Expiré</span>";
                        } elseif ($etat === 'En attente') {
                            $badge = "<span class='badge bg-warning text-dark'>En attente</span>";
                        } else {
                            $badge = "<span class='badge bg-secondary'>$etat</span>";
                        }

                        echo "<tr>
                            <td>" . htmlspecialchars($row['numero_contrat']) . "</td>
                            <td>" . htmlspecialchars($row['prenom_client']) . " " . htmlspecialchars($row['nom_client']) . "</td>
                            <td>" . htmlspecialchars($row['libelle']) . "</td>
                            <td>" . htmlspecialchars($row['date_debut']) . "</td>
                            <td>" . htmlspecialchars($row['date_fin']) . "</td>
                            <td>" . htmlspecialchars($row['montant']) . " MAD</td>
                            <td>$badge</td>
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