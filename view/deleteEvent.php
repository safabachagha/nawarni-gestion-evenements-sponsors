<?php

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../controller/EvenementC.php';
require_once __DIR__ . '/../model/Evenement.php';



//include '../../controller/EvenementC.php';


if(isset($_GET['idEv'])) {
    $idEv = $_GET['idEv']; // Récupérer l'ID de l'événement à supprimer
    
    // Supprimer l'événement de la base de données
    $evenementC = new EvenementC();
    $evenementC->deleteEvenement($idEv);
    
    // Rediriger vers backofficeEv.php après la suppression
   
    header("Location: ../view/html/backofficeEv.php");
   
    exit();
} else {
    // Rediriger vers backofficeEv.php si aucun identifiant n'est fourni
    header("Location: ../view/listEvent.php");
}
?>


