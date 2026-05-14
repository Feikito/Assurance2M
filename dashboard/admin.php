<?php
session_start();
require_once '../includes/db.php'; // utilise $conn (MySQLi)

// Redirection si admin non connecté
if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: ../login_admin.php');
    exit();
}

$nom_admin = $_SESSION['nom_admin'];
$prenom_admin = $_SESSION['prenom_admin'];

// Fonction pour compter les enregistrements dans une table
function compter($conn, $table) {
    $res = $conn->query("SELECT COUNT(*) FROM $table");
    $row = $res->fetch_row();
    return $row[0];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Administrateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="d-flex" id="wrapper">
    <div class="bg-dark border-end" id="sidebar-wrapper">
        <div class="sidebar-heading text-white p-4">Assurance 2M</div>
        <div class="list-group list-group-flush">
            <a href="admin.php" class="list-group-item list-group-item-action bg-dark text-white">🏠 Accueil</a>
            <a href="liste_clients.php" class="list-group-item list-group-item-action bg-dark text-white">👥 Clients</a>
            <a href="contrats.php" class="list-group-item list-group-item-action bg-dark text-white">📄 Contrats</a>
            <a href="paiements.php" class="list-group-item list-group-item-action bg-dark text-white">💳 Paiements</a>
            <a href="reclamations.php" class="list-group-item list-group-item-action bg-dark text-white">✉️ Réclamations</a>
            <a href="../logout.php" class="list-group-item list-group-item-action bg-danger text-white">🚪 Déconnexion</a>
        </div>
    </div>

    <div id="page-content-wrapper">
        <div class="container-fluid p-4">
            <h1 class="mt-4">Bienvenue, <?= htmlspecialchars($prenom_admin) ?> <?= htmlspecialchars($nom_admin) ?> 👋</h1>
            <p class="lead">Voici un aperçu rapide de la plateforme.</p>

            <div class="row">

                <div class="col-md-3 mb-4">
                    <a href="liste_clients.php" class="text-decoration-none">
                        <div class="card stat bg-primary text-white text-center shadow">
                            <div class="card-body">
                                <i class="fas fa-users fa-2x mb-2"></i><br>
                                <div class="fw-bold fs-4"><?= compter($conn, 'client') ?> Clients</div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-3 mb-4">
                    <a href="contrats.php" class="text-decoration-none">
                        <div class="card stat bg-success text-white text-center shadow">
                            <div class="card-body">
                                <i class="fas fa-file-contract fa-2x mb-2"></i><br>
                                <div class="fw-bold fs-4"><?= compter($conn, 'contrat') ?> Contrats</div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-3 mb-4">
                    <a href="paiements.php" class="text-decoration-none">
                        <div class="card stat bg-warning text-white text-center shadow">
                            <div class="card-body">
                                <i class="fas fa-credit-card fa-2x mb-2"></i><br>
                                <div class="fw-bold fs-4"><?= compter($conn, 'paiement') ?> Paiements</div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-3 mb-4">
                    <a href="reclamations.php" class="text-decoration-none">
                        <div class="card stat bg-danger text-white text-center shadow">
                            <div class="card-body">
                                <i class="fas fa-envelope-open-text fa-2x mb-2"></i><br>
                                <div class="fw-bold fs-4"><?= compter($conn, 'reclamation') ?> Réclamations</div>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
