
<?php
// Connexion base
try {
    $conn = new PDO('mysql:host=localhost;dbname=assurance_auto;charset=utf8', 'root', '');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Infos du nouvel admin
    $nom = 'feikito';
    $prenom = 'emelin';
    $email = 'admin2m@gmail.com';
    $mot_de_passe = 'admin123'; // mot de passe simple pour tester
    $role = 'SuperAdmin';

    // Hasher le mot de passe
    $hashed_password = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    // Insérer dans la table administrateur
    $stmt = $conn->prepare("INSERT INTO administrateur (nom_admin, prenom_admin, e_mail_admin, mot_de_passe_admin, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $prenom, $email, $hashed_password, $role]);

    echo "✅ Administrateur 'feikito emelin' créé avec succès !";

} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
?>
