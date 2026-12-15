<?php

require_once "../model/user.php";
require_once __DIR__ . '/../controller/userC.php';
require_once '../config.php';



// Démarrage de la session
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $userC = new userC(); 
    // Vérification de l'utilisateur
    $user = $userC->verify_user($email, $password);
    if ($user) {
        // Stockage des informations de l'utilisateur dans la session
        $_SESSION['user'] = $user;

        // Redirection vers la page sécurisée
        header('Location: ../view/font.php');
        exit;
    } else {
        // Gestion des erreurs si l'utilisateur n'est pas trouvé
        $error_message = "<p style='color: red;'><b>Adresse email ou mot de passe incorrect</b></p>";

        echo $error_message;
       
    }


}



include '../view/sign in up.php';

?>
