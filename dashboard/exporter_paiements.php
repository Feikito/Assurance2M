<?php

require_once '../includes/db.php';

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=paiements.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "<table border='1'>";
echo "<tr>
<th>Nom Client</th>
<th>Prénom Client</th>
<th>Date Paiement</th>
<th>Montant (MAD)</th>
<th>Mode de Paiement</th>
</tr>";

$query = $conn->query("
    SELECT paiement.*, client.nom_client, client.prenom_client
    FROM paiement
    JOIN contrat ON paiement.id_contrat = contrat.id_contrat
    JOIN client ON contrat.id_client = client.id_client
");

while ($paiement = $query->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($paiement['nom_client']) . "</td>";
    echo "<td>" . htmlspecialchars($paiement['prenom_client']) . "</td>";
    echo "<td>" . htmlspecialchars($paiement['date_paiement']) . "</td>";
    echo "<td>" . htmlspecialchars($paiement['montant_paiement']) . "</td>";
    echo "<td>" . htmlspecialchars($paiement['mode']) . "</td>";
    echo "</tr>";
}

echo "</table>";
?>