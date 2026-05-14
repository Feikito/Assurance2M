<?php


session_start();
include '../includes/db.php';

// 🔒 Sécuriser l'accès
if (!isset($_SESSION['client_connecte']) || $_SESSION['client_connecte'] !== true) {
    header('Location: ../login.php');
    exit();
}

// Infos du client connecté
$id_client = $_SESSION['id_client'];
$nom_client = $_SESSION['nom_client'];
$prenom_client = $_SESSION['prenom_client'];

include '../includes/header.php';

// Afficher le message de succès si présent
if (isset($_SESSION['success_reclamation'])) {
    echo '<div class="alert alert-success text-center">'.htmlspecialchars($_SESSION['success_reclamation']).'</div>';
    unset($_SESSION['success_reclamation']);
}
?>

<div class="container my-5">
  <h2 class="text-center mb-4">Bienvenue, <?= htmlspecialchars($prenom_client) ?> <?= htmlspecialchars($nom_client) ?> !</h2>

  <div class="row text-center">
    <div class="col-md-3 mb-4 d-flex">
      <div class="card shadow-sm dashboard-card w-100">
        <div class="card-body">
          <h5 class="card-title">Mes Contrats</h5>
          <p class="card-text">Consultez vos contrats d'assurance.</p>
          <a href="mes_contrats.php" class="btn btn-primary">Voir mes contrats</a>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-4 d-flex">
      <div class="card shadow-sm dashboard-card w-100">
        <div class="card-body">
          <h5 class="card-title">Mes Paiements</h5>
          <p class="card-text">Historique de mes paiements.</p>
          <a href="mes_paiements.php" class="btn btn-success">Voir mes paiements</a>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-4 d-flex">
      <div class="card shadow-sm dashboard-card w-100">
        <div class="card-body">
          <h5 class="card-title">Déposer une réclamation</h5>
          <p class="card-text">Signaler un problème rapidement.</p>
          <a href="../reclamation.php" class="btn btn-warning">Faire une réclamation</a>
        </div>
      </div>
    </div>
    <div class="col-md-3 mb-4 d-flex">
      <div class="card shadow-sm dashboard-card w-100">
        <div class="card-body">
          <h5 class="card-title">Mes réclamations</h5>
          <p class="card-text">Voir le suivi et la réponse de l'admin.</p>
          <a href="mes_reclamations.php" class="btn btn-info">Voir mes réclamations</a>
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mt-4">
    <a href="../logout.php" class="btn btn-outline-danger">Se déconnecter</a>
  </div>
</div>

<?php
include '../includes/footer.php';
?>