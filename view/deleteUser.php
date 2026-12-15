<?php
include '../controller/userC.php';





$userC = new userC(); //instanciation de l'objet

// Utilisez $_GET au lieu de $_POST pour récupérer l'ID
if (isset($_GET['id'])) {
    $userC->deleteuser($_GET['id']);
    header('Location: ../view/src/html/ui-card.php'); // Redirection vers ui-card.php
} else {
    // Gérez le cas où l'ID n'est pas défini dans l'URL
    echo "Erreur : ID non défini.";
}
?>




