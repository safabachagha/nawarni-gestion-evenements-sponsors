<?php

include '../../../controller/userC.php';
require_once "../../../config.php";
require_once "../../../model/user.php";

// Démarrage de la session
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérifier le captcha
    $captcha_response = $_POST['g-recaptcha-response'];
    $secret_key = '6Lc7rdEpAAAAAMTA7MFygGxioSV86A_Ls4tJPXHg'; // Remplacez par votre clé secrète reCAPTCHA
    $url = 'https://www.google.com/recaptcha/api/siteverify';
    $data = array(
        'secret' => $secret_key,
        'response' => $captcha_response
    );
    $options = array(
        'http' => array(
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'method' => 'POST',
            'content' => http_build_query($data)
        )
    );
    $context = stream_context_create($options);
    $response = file_get_contents($url, false, $context);
    $result = json_decode($response, true);

    // Vérifier si le captcha est valide
    if (!$result['success']) {
        // Captcha invalide, afficher un message d'erreur
        $error_message = "Captcha invalide.";
        echo $error_message;
        exit; // Arrêter le script ici car le captcha est invalide
    }

    // Le captcha est valide, continuer avec la vérification de l'utilisateur
    $email = $_POST['email'];
    $password = $_POST['password'];
    $userC = new userC(); 
    // Vérification de l'utilisateur
    $user1 = $userC->verify_userback($email, $password);
 
    if ($user1) {
        // Stockage des informations de l'utilisateur dans la session
        $_SESSION['user1'] = $user1;

        // Redirection vers la page sécurisée
        header('Location: ui-card.php');
        exit;
    } else {
        // Gestion des erreurs si l'utilisateur n'est pas trouvé
        $error_message = "Adresse email ou mot de passe incorrect";
        echo $error_message;
      
    }
}

include 'authentication-login.html';
?>
