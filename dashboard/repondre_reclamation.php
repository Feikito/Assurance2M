<?php
session_start();
require_once '../includes/db.php';

// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: ../login_admin.php');
    exit();
}

// Vérifier si l'ID de la réclamation est spécifié
if (!isset($_GET['id'])) {
    echo "❌ ID réclamation non spécifié.";
    exit();
}

$id_reclamation = (int) $_GET['id'];

include '../includes/header.php';
?>

<div class="container my-5">
  <h2 class="text-center mb-4">Répondre à la Réclamation #<?= htmlspecialchars($id_reclamation, ENT_QUOTES, 'UTF-8') ?></h2>

  <form action="traitement_reponse.php" method="POST">
    <input type="hidden" name="id_reclamation" value="<?= htmlspecialchars($id_reclamation, ENT_QUOTES, 'UTF-8') ?>">

    <div class="mb-3">
      <label for="reponse" class="form-label">Votre réponse</label>
      <textarea name="reponse" id="reponse" class="form-control" rows="6" required></textarea>
    </div>

    <div class="text-center">
      <button type="submit" class="btn btn-success px-5">Envoyer la réponse</button>
    </div>
  </form>
</div>

<?php include '../includes/footer.php'; ?>