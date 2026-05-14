<?php
require_once 'includes/db.php';
require_once 'includes/header.php';
?>

<div class="container my-5">
<?php
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='alert alert-danger'>❌ ID du contrat non fourni.</div>";
    include 'includes/footer.php';
    exit();
}

$id_contrat = intval($_GET['id']);

$query = "
    SELECT 
        c.id_contrat, c.numero_contrat, c.date_debut, c.date_fin, c.montant, c.etat,
        t.libelle AS type_assurance,
        v.immatriculation_vehicule, v.marque_vehicule, v.modele_vehicule,
        cl.nom_client, cl.prenom_client
    FROM contrat c
    JOIN type_assurance t ON c.id_type_assurance = t.id_type_assurance
    JOIN vehicule v ON c.id_vehicule = v.id_vehicule
    JOIN client cl ON c.id_client = cl.id_client
    WHERE c.id_contrat = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_contrat);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='alert alert-warning'>Ce contrat n'existe pas.</div>";
    include 'includes/footer.php';
    exit();
}

$contrat = $result->fetch_assoc();
$stmt->close();
?>

<h2 class="mb-4 text-center">Paiement du contrat</h2>
<div class="card mb-4">
  <div class="card-header bg-success text-white">Résumé du contrat</div>
  <div class="card-body">
    <p><strong>Contrat :</strong> <?= htmlspecialchars($contrat['numero_contrat']) ?></p>
    <p><strong>Client :</strong> <?= htmlspecialchars($contrat['prenom_client'] . ' ' . $contrat['nom_client']) ?></p>
    <p><strong>Véhicule :</strong> <?= htmlspecialchars($contrat['marque_vehicule'] . ' ' . $contrat['modele_vehicule']) ?> (<?= htmlspecialchars($contrat['immatriculation_vehicule']) ?>)</p>
    <p><strong>Type d'assurance :</strong> <?= htmlspecialchars($contrat['type_assurance']) ?></p>
    <p><strong>Montant :</strong> <?= htmlspecialchars($contrat['montant']) ?> MAD</p>
    <p><strong>Période :</strong> du <?= htmlspecialchars($contrat['date_debut']) ?> au <?= htmlspecialchars($contrat['date_fin']) ?></p>
  </div>
</div>

<form action="traitement_paiement.php" method="POST" class="mb-5">
  <input type="hidden" name="id_contrat" value="<?= $contrat['id_contrat'] ?>">

  <div class="mb-3">
    <label for="mode" class="form-label">Mode de paiement</label>
    <select class="form-select" id="mode" name="mode" required>
      <option value="">-- Choisir --</option>
      <option value="Carte bancaire">Carte bancaire</option>
      <option value="PayPal">PayPal</option>
      <option value="Virement">Virement bancaire</option>
    </select>
  </div>

  <button type="submit" class="btn btn-primary">Payer maintenant</button>
</form>

<?php include 'includes/footer.php'; ?>