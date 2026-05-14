<?php
session_start();
include 'includes/header.php';

// 🔒 Vérifier si client connecté
if (!isset($_SESSION['client_connecte']) || $_SESSION['client_connecte'] !== true) {
    header('Location: login.php');
    exit();
}
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Déposer une Réclamation</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="traitement_reclamation.php" method="POST" enctype="multipart/form-data">
                
                <div class="mb-3">
                    <label for="objet" class="form-label">Objet de la réclamation</label>
                    <input type="text" class="form-control" id="objet" name="objet" required>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Détail de votre réclamation</label>
                    <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="fichier" class="form-label">Joindre un fichier (facultatif)</label>
                    <input type="file" class="form-control" id="fichier" name="fichier">
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Envoyer la réclamation</button>
                </div>

            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>