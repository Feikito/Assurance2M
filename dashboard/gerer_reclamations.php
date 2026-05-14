<?php
session_start();
require_once '../includes/db.php';

// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: ../login_admin.php');
    exit();
}

// Afficher les messages de succès ou d'erreur
if (isset($_SESSION['success_reponse'])) {
    echo "<div class='alert alert-success text-center'>" . htmlspecialchars($_SESSION['success_reponse'], ENT_QUOTES, 'UTF-8') . "</div>";
    unset($_SESSION['success_reponse']);
}

if (isset($_SESSION['error_reponse'])) {
    echo "<div class='alert alert-danger text-center'>" . htmlspecialchars($_SESSION['error_reponse'], ENT_QUOTES, 'UTF-8') . "</div>";
    unset($_SESSION['error_reponse']);
}

include '../includes/header.php';
?>

<div class="container my-5">
  <h2 class="text-center mb-4">Gérer les Réclamations</h2>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Objet</th>
        <th>Message</th>
        <th>Réponse</th>
        <th>Date</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>

    <?php
    $stmt = $conn->query("SELECT id_reclamation, objet, message, reponse, date FROM reclamation");
    while ($row = $stmt->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id_reclamation'], ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($row['objet'], ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . nl2br(htmlspecialchars($row['message'], ENT_QUOTES, 'UTF-8')) . "</td>";
        echo "<td>" . (!empty($row['reponse']) ? nl2br(htmlspecialchars($row['reponse'], ENT_QUOTES, 'UTF-8')) : "<em>Pas encore de réponse</em>") . "</td>";
        echo "<td>" . htmlspecialchars($row['date'], ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td><a href='repondre_reclamation.php?id=" . htmlspecialchars($row['id_reclamation'], ENT_QUOTES, 'UTF-8') . "' class='btn btn-primary btn-sm'>Répondre</a></td>";
        echo "</tr>";
    }
    ?>

    </tbody>
  </table>

</div>

<?php include '../includes/footer.php'; ?>