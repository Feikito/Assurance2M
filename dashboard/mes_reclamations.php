<?php

session_start();
require_once '../includes/db.php';

// Vérifier si client connecté
if (!isset($_SESSION['client_connecte']) || $_SESSION['client_connecte'] !== true) {
    header('Location: ../login.php');
    exit();
}

$id_client = $_SESSION['id_client'];
include '../includes/header.php';
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Mes Réclamations</h2>
    <div class="mb-3 text-end">
        <a href="../reclamation.php" class="btn btn-primary">➕ Déposer une réclamation</a>
    </div>
    <div class="card shadow-sm">
        <div class="card-body">
            <?php
            $stmt = $conn->prepare("SELECT objet, message, reponse, date FROM reclamation WHERE id_client = ? ORDER BY date DESC");
            $stmt->bind_param("i", $id_client);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                echo '<div class="table-responsive">';
                echo '<table class="table table-striped">';
                echo '<thead><tr>
                        <th>Date</th>
                        <th>Objet</th>
                        <th>Message</th>
                        <th>Réponse de l\'admin</th>
                      </tr></thead><tbody>';

                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars(date('d/m/Y', strtotime($row['date']))) . '</td>';
                    echo '<td>' . htmlspecialchars($row['objet']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['message']) . '</td>';
                    echo '<td>';
                    if (!empty($row['reponse'])) {
                        echo htmlspecialchars($row['reponse']);
                    } else {
                        echo "<span class='badge bg-warning text-dark'>En attente</span>";
                    }
                    echo '</td>';
                    echo '</tr>';
                }

                echo '</tbody></table></div>';
            } else {
                echo '<div class="alert alert-info">Aucune réclamation déposée.</div>';
            }

            $stmt->close();
            ?>
        </div>
    </div>
    <div class="text-center mt-4">
        <a href="client.php" class="btn btn-secondary">Retour au tableau de bord</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>