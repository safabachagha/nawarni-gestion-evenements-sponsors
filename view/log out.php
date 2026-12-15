<?php
session_start();

// Vider la variable $_SESSION['user']
$_SESSION['user'] = null;

// Détruire toutes les données de session
//session_destroy();
$_SESSION['status'] = "<div class='alert alert-success'>You Logged Out Successfully !</div>";

header("Location:login.php");
exit;
?>
