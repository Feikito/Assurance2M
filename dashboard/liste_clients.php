<?php
session_start();
require_once '../includes/db.php';

// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: ../login_admin.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Clients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="d-flex" id="wrapper">
    <?php include 'sidebar.php'; ?>

    <div id="page-content-wrapper" class="container-fluid p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>👥 Liste des Clients</h2>
            <!-- Barre de recherche -->
            <form action="liste_clients.php" method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Rechercher un client..." value="<?= htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" class="btn btn-primary">🔍 Rechercher</button>
            </form>
        </div>

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Récupérer le mot-clé de recherche
                $search = $_GET['search'] ?? '';

                // Construire la requête SQL en fonction de la recherche
                if (!empty($search)) {
                    $stmt = $conn->prepare("SELECT * FROM client WHERE nom_client LIKE ? OR prenom_client LIKE ? OR e_mail_client LIKE ? ORDER BY nom_client ASC");
                    $searchTerm = '%' . $search . '%';
                    $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
                    $stmt->execute();
                    $result = $stmt->get_result();
                } else {
                    $result = $conn->query("SELECT * FROM client ORDER BY nom_client ASC");
                }

                // Afficher les résultats
                while ($client = $result->fetch_assoc()) {
                    $id = $client['id_client'];
                    $nom = htmlspecialchars($client['nom_client']);
                    $prenom = htmlspecialchars($client['prenom_client']);
                    $email = htmlspecialchars($client['e_mail_client']);
                    $statut = $client['statut'] ?? 'actif';

                    echo "<tr>";
                    echo "<td>$nom</td>";
                    echo "<td>$prenom</td>";
                    echo "<td>$email</td>";

                    // ✅ Badge Statut
                    echo "<td>" . ($statut === 'actif'
                        ? "<span class='badge bg-success'>✅ Actif</span>"
                        : "<span class='badge bg-secondary'>❌ Désactivé</span>") . "</td>";

                    // 🔧 Actions
                    echo "<td>";
                    echo "<a href='modifier_client.php?id=$id' class='btn btn-sm btn-primary me-1'>✏️ Modifier</a>";

                    if ($statut === 'actif') {
                        echo "<a href='desactiver_client.php?id=$id' class='btn btn-sm btn-warning'>🚫 Désactiver</a>";
                    } else {
                        echo "<a href='activer_client.php?id=$id' class='btn btn-sm btn-success'>✅ Réactiver</a>";
                    }

                    echo "</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>