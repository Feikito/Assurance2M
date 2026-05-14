<?php include 'includes/header.php'; ?>

<div class="container my-5">
  <h2 class="mb-4 text-center">Créer un compte</h2>
  <form action="traitement_register.php" method="POST">
    <div class="card mb-4">
      <div class="card-header bg-primary text-white">Informations personnelles</div>
      <div class="card-body row g-3">
        <div class="col-md-6">
          <label for="nom" class="form-label">Nom</label>
          <input type="text" class="form-control" id="nom" name="nom" required>
        </div>
        <div class="col-md-6">
          <label for="prenom" class="form-label">Prénom</label>
          <input type="text" class="form-control" id="prenom" name="prenom" required>
        </div>
        <div class="col-md-6">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="col-md-6">
          <label for="telephone" class="form-label">Téléphone</label>
          <input type="text" class="form-control" id="telephone" name="telephone" required>
        </div>
        <div class="col-md-6">
          <label for="mot_de_passe" class="form-label">Mot de passe</label>
          <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
        </div>
        <div class="col-12">
          <label for="adresse" class="form-label">Adresse</label>
          <input type="text" class="form-control" id="adresse" name="adresse" required>
        </div>
      </div>
    </div>

    <!-- Bouton de validation -->
    <div class="text-center">
      <button type="submit" class="btn btn-success px-5">Créer un compte</button>
    </div>
  </form>
</div>

<?php include 'includes/footer.php'; ?>