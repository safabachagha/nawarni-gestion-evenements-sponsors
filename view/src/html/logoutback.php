<?php
// Démarrer la session
session_start();

// Vider la variable $_SESSION['user']
$_SESSION['user1'] = null;

// Détruire toutes les données de session
//session_destroy();

// Rediriger vers la page de connexion
header('Location: loginback.php');
exit;
?>
