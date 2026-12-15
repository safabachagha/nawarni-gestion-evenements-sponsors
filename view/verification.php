<?php
// Vérification de la réponse du captcha
if(isset($_POST['captcha']) && !empty($_POST['captcha'])) {
   
    $captcha_answer = 12;
    
    // Récupération de la réponse saisie par l'utilisateur
    $user_answer = $_POST['captcha'];
    
    // Vérification si la réponse est correcte
    if($user_answer == $captcha_answer) {
        echo "Captcha correct ! Vous êtes humain.";
        header('Location: ../view/verify_emailform.php');
    } else {
        echo "Captcha incorrect. Veuillez réessayer.";
        header('Location: ../view/sign in up.php');
    }
} else {
    // Si le champ captcha est vide
    echo "Veuillez saisir une réponse au captcha.";
}
?>

