<?php include 'includes/header.php'; ?>

<div class="container my-5">
  <h2 class="mb-4 text-center">Formulaire de Souscription</h2>
  <form action="traitement_souscription.php" method="POST">
    

    <!-- Informations client -->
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


    <!-- Informations véhicule -->
    <div class="card mb-4">
      <div class="card-header bg-secondary text-white">Informations du véhicule</div>
      <div class="card-body row g-3">
        <div class="col-md-6">
          <label for="immatriculation" class="form-label">Immatriculation</label>
          <input type="text" class="form-control" id="immatriculation" name="immatriculation" required>
        </div>
        <div class="col-md-6">
          <label for="marque" class="form-label">Marque</label>
          <input type="text" class="form-control" id="marque" name="marque" required>
        </div>
        <div class="col-md-6">
          <label for="modele" class="form-label">Modèle</label>
          <input type="text" class="form-control" id="modele_vehicule" name="modele_vehicule" required>
        </div>
        <div class="col-md-6">
          <label for="annee" class="form-label">Année</label>
          <input type="number" class="form-control" id="annee" name="annee" required>
        </div>
        <div class="col-md-6">
          <label for="type" class="form-label">Type de véhicule</label>
          <select class="form-select" id="type" name="type" required>
            <option value="">-- Sélectionner --</option>
            <option value="Citadine">Citadine</option>
            <option value="Berline">Berline</option>
            <option value="4x4">4x4</option>
            <option value="Utilitaire">Utilitaire</option>
          </select>
        </div>
      </div>
    </div>


    <!-- Type d'assurance -->
    <div class="card mb-4">
      <div class="card-header bg-dark text-white">Choix du contrat d’assurance</div>
      <div class="card-body row g-3">
        <div class="col-md-6">
          <label for="id_type_assurance" class="form-label">Type de contrat</label>
          <select class="form-select" id="id_type_assurance" name="id_type_assurance" onchange="updateMontant()" required>
            <option value="">-- Sélectionner --</option>
            <option value="1">Responsabilité civile – 800 MAD</option>
            <option value="2">Intermédiaire – 1 500 MAD</option>
            <option value="3">Tous risques – 2 500 MAD</option>
          </select>
        </div>
        <div class="col-md-6">
          <label for="montant" class="form-label">Montant</label>
          <input type="text" class="form-control" id="montant" name="montant" readonly>
        </div>
        <div class="col-md-6">
          <label for="date_debut" class="form-label">Date début</label>
          <input type="date" class="form-control" name="date_debut" required>
        </div>
        <div class="col-md-6">
          <label for="date_fin" class="form-label">Date fin</label>
          <input type="date" class="form-control" name="date_fin" required>
        </div>
      </div>
    </div>


    <!-- Bouton de validation -->
    <div class="text-center">
      <button type="submit" class="btn btn-success px-5">Valider la souscription</button>
    </div>

  </form>
</div>


<!-- Script JS pour le montant -->
<script>
  function updateMontant() {
    const type = document.getElementById("id_type_assurance").value;
    const montant = document.getElementById("montant");

    if (type === "1") montant.value = "800";
    else if (type === "2") montant.value = "1500";
    else if (type === "3") montant.value = "2500";
    else montant.value = "";
  }
</script>

<?php include 'includes/footer.php'; ?>