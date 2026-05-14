<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: ../login_admin.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Liste des Clients</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="d-flex" id="wrapper">
  <?php include 'sidebar.php'; ?>

  <div id="page-content-wrapper">
    <div class="container-fluid p-4">
      <h2 class="mb-4">👥 Liste des Clients</h2>

      <div class="table-responsive shadow-sm">
        <table class="table table-striped table-bordered align-middle">
          <thead class="table-dark text-center">
            <tr>
              <th>#</th>
              <th>Nom</th>
              <th>Prénom</th>
              <th>Email</th>
              <th>Téléphone</th>
              <th>Adresse</th>
              <th>Inscription</th>
              <th>Statut Contrat</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $stmt = $conn->query("SELECT * FROM client ORDER BY id_client DESC");
            $today = date('Y-m-d');
            while ($client = $stmt->fetch_assoc()) {
                // Récupérer la date de fin du dernier contrat du client
                $id_client = $client['id_client'];
                $contrat = $conn->query("SELECT date_fin FROM contrat WHERE id_client = $id_client ORDER BY date_fin DESC LIMIT 1");
                $statut = "<span class='badge bg-secondary'>Aucun contrat</span>";
                if ($contrat && $contrat->num_rows > 0) {
                    $contrat_row = $contrat->fetch_assoc();
                    $date_fin = $contrat_row['date_fin'];
                    if ($date_fin < $today) {
                        $statut = "<span class='badge bg-danger'>Expiré</span>";
                    } else {
                        $statut = "<span class='badge bg-success'>Actif</span>";
                    }
                }

                echo "<tr>
                        <td class='text-center'>{$client['id_client']}</td>
                        <td>" . htmlspecialchars($client['nom_client']) . "</td>
                        <td>" . htmlspecialchars($client['prenom_client']) . "</td>
                        <td>" . htmlspecialchars($client['e_mail_client']) . "</td>
                        <td>" . htmlspecialchars($client['téléphone_client']) . "</td>
                        <td>" . htmlspecialchars($client['adresse_client']) . "</td>
                        <td class='text-center'>" . htmlspecialchars($client['date_inscription_client']) . "</td>
                        <td class='text-center'>$statut</td>
                      </tr>";
            }
            ?>
          </tbody>
        </table>
      </div>

      <div class="text-center mt-4">
        <a href="admin.php" class="btn btn-secondary">⬅ Retour</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>