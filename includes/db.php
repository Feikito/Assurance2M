<?php
$conn = new mysqli("localhost", "root", "", "assurance_auto");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}
?>
