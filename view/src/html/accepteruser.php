<?php
include '../../../controller/userC.php';
require_once "../../../models/user.php";

// Vérifier si l'identifiant de l'utilisateur est passé dans l'URL
if(isset($_GET['id'])) {
    $userId = $_GET['id'];

    // Créer une instance de la classe UserC
    $userC = new UserC();

    // Appeler la méthode bloqueUser pour bloquer l'utilisateur
    if($userC->accepteruser($userId)) {
        // Rediriger vers une page de succès ou une autre page
        header('Location: ui-card.php');
        exit();
        $i=0;
    } else {
        // Gérer les cas d'erreur si la méthode bloqueUser retourne faux
        echo "Une erreur s'est produite lors du blocage de l'utilisateur.";
    }
} else {
    // Si l'identifiant de l'utilisateur n'est pas passé dans l'URL, rediriger vers une autre page ou afficher un message d'erreur
    header('Location: ui-card.php');
    exit();
}
?>
