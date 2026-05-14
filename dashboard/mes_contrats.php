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
    <h2 class="text-center mb-4">Mes Contrats d'Assurance</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php
            try {
                // Récupérer les contrats du client connecté
                $stmt = $conn->prepare("
                    SELECT c.numero_contrat, c.date_debut, c.date_fin, c.montant, c.etat, t.libelle 
                    FROM contrat c
                    JOIN type_assurance t ON c.id_type_assurance = t.id_type_assurance
                    WHERE c.id_client = ?
                ");
                $stmt->bind_param("i", $id_client); // Remplacez :id_client par un paramètre MySQLi (?)
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    echo '<div class="table-responsive">';
                    echo '<table class="table table-striped">';
                    echo '<thead><tr>
                            <th>Numéro Contrat</th>
                            <th>Date de Début</th>
                            <th>Date de Fin</th>
                            <th>Type d\'assurance</th>
                            <th>Montant</th>
                            <th>État</th>
                          </tr></thead><tbody>';

                    while ($contrat = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($contrat['numero_contrat'], ENT_QUOTES, 'UTF-8') . '</td>';
                        echo '<td>' . htmlspecialchars(date('d/m/Y', strtotime($contrat['date_debut'])), ENT_QUOTES, 'UTF-8') . '</td>';
                        echo '<td>' . htmlspecialchars(date('d/m/Y', strtotime($contrat['date_fin'])), ENT_QUOTES, 'UTF-8') . '</td>';
                        echo '<td>' . htmlspecialchars($contrat['libelle'], ENT_QUOTES, 'UTF-8') . '</td>';
                        echo '<td>' . htmlspecialchars(number_format($contrat['montant'], 2), ENT_QUOTES, 'UTF-8') . ' MAD</td>';
                        echo '<td>' . htmlspecialchars($contrat['etat'], ENT_QUOTES, 'UTF-8') . '</td>';
                        echo '</tr>';
                    }

                    echo '</tbody></table></div>';
                } else {
                    echo '<div class="alert alert-info">Aucun contrat trouvé.</div>';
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