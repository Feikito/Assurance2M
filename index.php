<?php include 'includes/header.php'; ?>

<!-- HERO avec image de fond -->
<section class="hero">
  <div class="container">
    <h1 class="display-4 fw-bold">Bienvenue chez <span class="text-warning">Assurance 2M</span></h1>
    <p class="lead">Votre assurance auto simple, rapide et efficace</p>
    <a href="souscription.php" class="btn btn-warning btn-lg mt-3">🚗 Souscrire maintenant</a>
  </div>
</section>



<!-- Section des formules -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5">Nos types d'assurance</h2>
    <div class="row g-4">

      <!-- RC -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalRC" style="cursor:pointer;">
          <img src="assets/img/img3.png" class="card-img-top" alt="RC">
          <div class="card-body text-center">
            <h5 class="card-title">Responsabilité Civile (RC)</h5>
            <p class="card-text text-muted">La couverture minimale obligatoire.</p>
          </div>
        </div>
      </div>



      <!-- Intermédiaire -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalInter" style="cursor:pointer;">
          <img src="assets/img/img1.png" class="card-img-top" alt="Intermédiaire">
          <div class="card-body text-center">
            <h5 class="card-title">Intermédiaire</h5>
            <p class="card-text text-muted">Protection contre vol, incendie, bris de glace.</p>
          </div>
        </div>
      </div>

      
      <!-- Tous Risques -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTousRisques" style="cursor:pointer;">
          <img src="assets/img/img2.png" class="card-img-top" alt="Tous Risques">
          <div class="card-body text-center">
            <h5 class="card-title">Tous Risques</h5>
            <p class="card-text text-muted">Couverture maximale contre tous les dommages.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Modal RC -->
<div class="modal fade" id="modalRC" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Responsabilité Civile (RC)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>La Responsabilité Civile est l’assurance minimale obligatoire qui couvre les dommages causés à des tiers.</p>
        <ul>
          <li>Indemnisation des victimes en cas d'accident</li>
          <li>Obligatoire pour tous les véhicules</li>
        </ul>
        <p class="fw-bold">Prix : 800 MAD / an</p>
      </div>
      <div class="modal-footer">
        <a href="souscription.php?type=rc" class="btn btn-primary">Souscrire</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal Intermédiaire -->
<div class="modal fade" id="modalInter" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title">Assurance Intermédiaire</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>L’assurance intermédiaire offre une couverture élargie par rapport à la RC simple.</p>
        <ul>
          <li>Vol</li>
          <li>Incendie</li>
          <li>Bris de glace</li>
        </ul>
        <p class="fw-bold">Prix : 1500 MAD / an</p>
      </div>
      <div class="modal-footer">
        <a href="souscription.php?type=intermediaire" class="btn btn-info text-white">Souscrire</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tous Risques -->
<div class="modal fade" id="modalTousRisques" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Assurance Tous Risques</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>La protection la plus complète qui couvre tous types de dommages, y compris responsables.</p>
        <ul>
          <li>Accidents responsables ou non</li>
          <li>Catastrophes naturelles</li>
          <li>Dommages matériels</li>
        </ul>
        <p class="fw-bold">Prix : 2500 MAD / an</p>
      </div>
      <div class="modal-footer">
        <a href="souscription.php?type=tous_risques" class="btn btn-success">Souscrire</a>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>