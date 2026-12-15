<?php

session_start();
require_once "../model/user.php";
require_once __DIR__ . '/../controller/userC.php';
require_once '../config.php';

// Vérifie si les mots de passe correspondent
if ($_POST['new_password'] != $_POST['confirm_password']) {
    // Redirige vers la page change_password.php avec un message d'erreur
    header('Location: change_password.php?error=password_mismatch');
    exit;
}

// Récupère l'e-mail de l'utilisateur à partir de la session
if(isset($_SESSION['user2'])) {
    $email = $_SESSION['user2']['email'];
} else {
    // Redirige vers une page d'erreur si l'e-mail n'est pas trouvé dans la session
    header('Location: error_page.php');
    exit;
}



// Récupère le nouveau mot de passe
$new_password = $_POST['new_password'];

// Met à jour le mot de passe de l'utilisateur dans la base de données en utilisant votre classe userC
$userC = new userC();
$userC->updatePassword($email, $new_password);

// Redirige vers la page change_password.php avec un message de succès
header('Location: change_password.php?success=password_changed');
exit;
?>
