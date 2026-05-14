<?php
require_once 'includes/db.php';

if (!isset($_POST['id_contrat']) || !isset($_POST['mode'])) {
    echo "<div style='color:red;'>Erreur : données de paiement incomplètes.</div>";
    exit();
}

$id_contrat = intval($_POST['id_contrat']);
$mode = $_POST['mode'];
$date_paiement = date('Y-m-d');

try {
    // ✅ Récupération du montant
    $stmt = $conn->prepare("SELECT montant FROM contrat WHERE id_contrat = ?");
    $stmt->bind_param("i", $id_contrat);
    $stmt->execute();
    $stmt->bind_result($montant);
    if (!$stmt->fetch()) {
        echo "<div style='color:red;'>Contrat introuvable.</div>";
        exit();
    }
    $stmt->close();

    // ✅ Insertion paiement
    $stmt = $conn->prepare("INSERT INTO paiement (date_paiement, montant_paiement, mode, id_contrat) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdsi", $date_paiement, $montant, $mode, $id_contrat);
    $stmt->execute();
    $stmt->close();

    
    // ✅ Mise à jour de l'état du contrat
    $stmt = $conn->prepare("UPDATE contrat SET etat = 'Actif' WHERE id_contrat = ?");
    $stmt->bind_param("i", $id_contrat);
    $stmt->execute();
    $stmt->close();

    
    // ✅ Redirection vers page de confirmation
header("Location: confirmation_paiement.php");
exit();


} catch (Exception $e) {
    echo "<div style='color:red;'>Erreur : " . $e->getMessage() . "</div>";
}
