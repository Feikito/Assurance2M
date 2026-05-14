<?php
session_start();
require_once 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Données client
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
    $adresse = $_POST['adresse'];
    $date_inscription = date('Y-m-d');
    $statut = 'actif';

    // 2. Véhicule
    $immatriculation = $_POST['immatriculation'];
    $marque = $_POST['marque'];
    $modele = $_POST['modele_vehicule'];
    $annee = $_POST['annee'];
    $type_vehicule = $_POST['type'];

    // 3. Contrat
    $numero_contrat = uniqid("CT-");
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $montant = $_POST['montant'];
    $etat = "En attente";
    $id_type_assurance = $_POST['id_type_assurance'];

    try {
        $conn->begin_transaction();

        // ✅ 1. Client
        $stmt = $conn->prepare("INSERT INTO client (nom_client, prenom_client, e_mail_client, téléphone_client, mot_de_passe_client, adresse_client, date_inscription_client, statut) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $nom, $prenom, $email, $telephone, $mot_de_passe, $adresse, $date_inscription, $statut);
        $stmt->execute();
        $id_client = $stmt->insert_id;
        $stmt->close();

        // ✅ 2. Véhicule
        $stmt = $conn->prepare("INSERT INTO vehicule (immatriculation_vehicule, marque_vehicule, modele_vehicule, annee_vehicule, type_vehicule, id_client) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $immatriculation, $marque, $modele, $annee, $type_vehicule, $id_client);
        $stmt->execute();
        $id_vehicule = $stmt->insert_id;
        $stmt->close();

        // ✅ 3. Contrat
        $stmt = $conn->prepare("INSERT INTO contrat (numero_contrat, date_debut, date_fin, montant, etat, id_vehicule, id_type_assurance, id_client) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdsiii", $numero_contrat, $date_debut, $date_fin, $montant, $etat, $id_vehicule, $id_type_assurance, $id_client);
        $stmt->execute();
        $id_contrat = $stmt->insert_id;
        $stmt->close();

        $conn->commit();

        // ✅ Redirection vers le paiement
        header("Location: paiement.php?id=$id_contrat");
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        die("Erreur lors de la souscription : " . $e->getMessage());
    }
}
?>