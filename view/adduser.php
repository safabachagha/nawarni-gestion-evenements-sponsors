<?php


include '../controller/userC.php';
require_once "../model/user.php";
//include '../view/sign in up.php';
require_once '../config.php';

$userC = new userC(); 

// Récupération des valeurs des paramètres POST
$nom = isset($_POST['nom']) ? $_POST['nom'] : '';
$prenom = isset($_POST['prenom']) ? $_POST['prenom'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$mdp = isset($_POST['mdp']) ? $_POST['mdp'] : '';
$niveau = isset($_POST['niveau']) ? $_POST['niveau'] : '';
$fonctionalite = isset($_POST['fonctionalite']) ? $_POST['fonctionalite'] : '';
$cin = isset($_POST['cin']) ? $_POST['cin'] : '';
$telephone = isset($_POST['telephone']) ? $_POST['telephone'] : '';

// Ajouter un utilisateur uniquement si toutes les valeurs sont définies
if(!empty($nom) && !empty($prenom) && !empty($email) && !empty($mdp) /*&& !empty($niveau)*/ && !empty($fonctionalite) && !empty($cin)  && !empty($telephone)) {
    // Ajout de l'utilisateur avec les valeurs des paramètres POST
    $user1 = new User($nom, $prenom, $email, $mdp, $niveau, $fonctionalite, $cin,$telephone);
    $userC->adduser($user1);
  //$_SESSION['user']=$user;
  
     header('location:../view/sign in up.php');
     
} else {
    // Affichage d'un message si les paramètres POST ne sont pas tous définis
   echo "Tous les paramètres ne sont pas définis.";
}
?>
