<?php
include 'includes/header.php';
?>

<div class="container my-5" style="max-width: 500px;">
  <h2 class="text-center mb-4">Connexion Client</h2>
  
  <?php
  if (isset($_SESSION['success_register'])) {
    echo "<div class='alert alert-success'>" . htmlspecialchars($_SESSION['success_register'], ENT_QUOTES, 'UTF-8') . "</div>";
    unset($_SESSION['success_register']);
  }

  if (isset($_GET['erreur'])) {
    echo "<div class='alert alert-danger'>Identifiants invalides. Veuillez réessayer.</div>";
  }
  ?>

  <form action="traitement_login.php" method="POST">
    <div class="mb-3">
      <label for="email" class="form-label">Adresse Email</label>
      <input type="email" class="form-control" id="email" name="email" required>
    </div>

    <div class="mb-3">
      <label for="mot_de_passe" class="form-label">Mot de passe</label>
      <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
    </div>

    <div class="d-grid">
      <button type="submit" class="btn btn-primary">Se connecter</button>
    </div>
  </form>

</div>

<?php
include 'includes/footer.php';
?>