<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_connecte']) || $_SESSION['admin_connecte'] !== true) {
    header('Location: ../login_admin.php');
    exit();
}

if (!isset($_GET['id'])) {
    die("❌ ID client manquant.");
}

$id_client = (int) $_GET['id'];

// Récupérer les infos du client
$stmt = $conn->prepare("SELECT * FROM client WHERE id_client = ?");
$stmt->bind_param("i", $id_client);
$stmt->execute();
$result = $stmt->get_result();
$client = $result->fetch_assoc();

if (!$client) {
    die("❌ Client introuvable.");
}

// Si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $adresse = $_POST['adresse'];

    $update = $conn->prepare("UPDATE client SET nom_client = ?, prenom_client = ?, e_mail_client = ?, téléphone_client = ?, adresse_client = ? WHERE id_client = ?");
    $update->bind_param("sssssi", $nom, $prenom, $email, $telephone, $adresse, $id_client);
    $update->execute();

    header('Location: clients.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier Client</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container my-5">
  <h2 class="mb-4">✏️ Modifier les informations du client</h2>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Nom</label>
      <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($client['nom_client']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Prénom</label>
      <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($client['prenom_client']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($client['e_mail_client']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Téléphone</label>
      <input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($client['téléphone_client']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Adresse</label>
      <input type="text" name="adresse" class="form-control" value="<?= htmlspecialchars($client['adresse_client']) ?>" required>
    </div>

    <button type="submit" class="btn btn-success">💾 Enregistrer</button>
    <a href="clients.php" class="btn btn-secondary">↩️ Annuler</a>
  </form>
</div>

</body>
</html>