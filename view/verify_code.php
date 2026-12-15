<?php
session_start();

// Vérifie si le code entré par l'utilisateur correspond au code secret stocké dans la variable de session

if (isset($_SESSION['secret_code']) && $_POST['code'] == $_SESSION['secret_code']) {
    // Code valide, redirige vers la page pour changer le mot de passe
    header('Location: change_password.php');
    exit;
} else {
    // Code invalide, redirige vers la page enter_code.php avec un message d'erreur
    header('Location: enter_code.php?error=invalid_code');
    exit;
}
?>
