<?php
session_start();
include 'includes/header.php';
?>

<div class="container my-5">
  <h2 class="text-center mb-4">Connexion Administrateur</h2>

  <?php
  if (isset($_SESSION['erreur_login_admin'])) {
      echo '<div class="alert alert-danger text-center">' . $_SESSION['erreur_login_admin'] . '</div>';
      unset($_SESSION['erreur_login_admin']);
  }
  ?>

  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <form action="traitement_login_admin.php" method="POST">

            <div class="mb-3">
              <label for="email" class="form-label">Email Administrateur</label>
              <input type="email" class="form-control" id="email" name="email" required>
            </div>

            <div class="mb-3">
              <label for="mot_de_passe" class="form-label">Mot de Passe</label>
              <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
            </div>

            <div class="text-center">
              <button type="submit" class="btn btn-primary">Se connecter</button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
include 'includes/footer.php';
?>
