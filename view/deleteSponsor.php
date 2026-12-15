<?php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../controller/SponsorsC.php';

if(isset($_GET['idSp'])) {
    $idSp = $_GET['idSp']; // Récupérer l'ID du sponsor à supprimer
    
    // Supprimer le sponsor de la base de données
    $sponsorsC = new SponsorsC();
    $sponsorsC->deleteSponsor($idSp);
    
    // Rediriger vers backofficeEv.php après la suppression
    header("Location: ../view/html/backofficeEv.php");
    exit();
} else {
    // Rediriger vers backofficeEv.php si aucun identifiant n'est fourni
    header("Location: ../view/listSponsor.php");
    exit();
}

?>
