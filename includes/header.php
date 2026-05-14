<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Assurance 2M</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Font Awesome pour les icônes -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Ton style personnalisé -->
  <link rel="stylesheet" href="/Assurance/assets/css/style.css?v=2"> <!-- ici -->

</head>

<body>

<!-- ✅ HEADER RESPONSIVE -->
<header class="site-header">
  <div class="container d-flex justify-content-between align-items-center py-3">
    <div class="logo text-white fs-3 fw-bold">
      <a href="/Assurance/index.php" class="text-white text-decoration-none">Assurance 2M</a> <!-- ici -->
    </div>

    <!-- Menu desktop -->
    <nav class="main-nav d-none d-md-flex">
      <a href="/Assurance/index.php">Accueil</a> <!-- ici -->
      <a href="/Assurance/souscription.php">Souscription</a> <!-- ici -->
      <a href="/Assurance/paiement.php">Paiement</a> <!-- ici -->
      <a href="/Assurance/reclamation.php">Réclamation</a> <!-- ici -->
      <a href="/Assurance/login.php">Connexion</a> <!-- ici -->
    </nav>

    <!-- Bouton mobile -->
    <div class="menu-toggle d-md-none text-white fs-3" onclick="toggleMenu()">☰</div>
  </div>
</header>

<!-- Menu mobile -->
<nav class="mobile-nav d-md-none bg-primary text-white" id="mobileNav">
  <a href="/Assurance/index.php">Accueil</a>
  <a href="/Assurance/souscription.php">Souscription</a>
  <a href="/Assurance/paiement.php">Paiement</a>
  <a href="/Assurance/reclamation.php">Réclamation</a>
  <a href="/Assurance/login.php">Connexion</a>
</nav>

<!-- JS toggle mobile -->
<script>
function toggleMenu() {
  const nav = document.getElementById('mobileNav');
  nav.style.display = nav.style.display === 'block' ? 'none' : 'block';
}
</script>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>