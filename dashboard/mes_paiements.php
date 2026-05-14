<?php
session_start();
include '../includes/db.php';

// 🔒 Sécuriser l'accès
if (!isset($_SESSION['client_connecte']) || $_SESSION['client_connecte'] !== true) {
    header('Location: ../login.php');
    exit();
}

// Infos client connecté
$id_client = $_SESSION['id_client'];

include '../includes/header.php';
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Historique de Mes Paiements</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php
            try {
                // Récupérer les paiements du client connecté
                $stmt = $conn->prepare("
                    SELECT p.date_paiement, p.montant_paiement, p.mode, c.numero_contrat
                    FROM paiement p
                    JOIN contrat c ON p.id_contrat = c.id_contrat
                    WHERE c.id_client = ?
                    ORDER BY p.date_paiement DESC
                ");
                $stmt->bind_param("i", $id_client); // Lier le paramètre MySQLi (?)
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    echo '<div class="table-responsive">';
                    echo '<table class="table table-striped">';
                    echo '<thead><tr>
                            <th>Numéro Contrat</th>
                            <th>Date du Paiement</th>
                            <th>Montant</th>
                            <th>Mode de Paiement</th>
                          </tr></thead><tbody>';

                    while ($paiement = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($paiement['numero_contrat'], ENT_QUOTES, 'UTF-8') . '</td>';
                        echo '<td>' . htmlspecialchars(date('d/m/Y', strtotime($paiement['date_paiement'])), ENT_QUOTES, 'UTF-8') . '</td>';
                        echo '<td>' . htmlspecialchars(number_format($paiement['montant_paiement'], 2), ENT_QUOTES, 'UTF-8') . ' MAD</td>';
                        echo '<td>' . htmlspecialchars($paiement['mode'], ENT_QUOTES, 'UTF-8') . '</td>';
                        echo '</tr>';
                    }

                    echo '</tbody></table></div>';
                } else {
                    echo '<div class="alert alert-info">Aucun paiement trouvé.</div>';
                }

                $stmt->close();
            } catch (Exception $e) {
                echo '<div class="alert alert-danger">Erreur : ' . $e->getMessage() . '</div>';
            }
            ?>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="client.php" class="btn btn-secondary">Retour au tableau de bord</a>
    </div>
</div>

<?php
include '../includes/footer.php';
?>