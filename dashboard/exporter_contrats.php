<?php

require_once '../includes/db.php';

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=contrats.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "<table border='1'>";
echo "<tr>
<th>Nom Client</th>
<th>Prénom Client</th>
<th>Numéro Contrat</th>
<th>Date Début</th>
<th>Date Fin</th>
<th>Montant (MAD)</th>
<th>État</th>
</tr>";

$query = $conn->query("
    SELECT contrat.*, client.nom_client, client.prenom_client
    FROM contrat
    JOIN client ON contrat.id_client = client.id_client
");

while ($contrat = $query->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($contrat['nom_client']) . "</td>";
    echo "<td>" . htmlspecialchars($contrat['prenom_client']) . "</td>";
    echo "<td>" . htmlspecialchars($contrat['numero_contrat']) . "</td>";
    echo "<td>" . htmlspecialchars($contrat['date_debut']) . "</td>";
    echo "<td>" . htmlspecialchars($contrat['date_fin']) . "</td>";
    echo "<td>" . htmlspecialchars($contrat['montant']) . "</td>";
    echo "<td>" . htmlspecialchars($contrat['etat']) . "</td>";
    echo "</tr>";
}

echo "</table>";
?>