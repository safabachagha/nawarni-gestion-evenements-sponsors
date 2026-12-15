

<?php


session_start();

require __DIR__ . '../twilio-php-main/src/Twilio/autoload.php';


// Remplacez ces valeurs par les informations de votre compte Twilio
$sid = 'VOTRE_ACCOUNT_SID';
$token = 'VOTRE_AUTH_TOKEN';
$twilio_number = '+1XXXXXXXXXX';

// Vérifie si les paramètres e-mail et téléphone sont passés via GET
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['email']) && isset($_GET['telephone'])) {
    $email = $_SESSION['user2']['email'];
    $telephone =$_SESSION['user2']['telephone'];
    
    // Affiche la valeur de $telephone
    echo "Valeur de \$telephone : " . $telephone;

    // Affiche la valeur de $telephone avec var_dump()
    var_dump($telephone);
    
    // Affiche le numéro de téléphone dans le journal des erreurs du serveur
    error_log("Numéro de téléphone envoyé à Twilio : " . $telephone);

    // Vérifie si le numéro de téléphone est valide
    if (preg_match('/^\+216\d{8}$/', $telephone)) { // Vérification du format du numéro tunisien
        // Numéro de téléphone valide, génère un code secret et envoie un message SMS avec le code secret
        $secret_code = mt_rand(1000, 9999); // Génère un code aléatoire à 4 chiffres
        $_SESSION['secret_code'] = $secret_code;

        // Initialisation du client Twilio
        $client = new Twilio\Rest\Client($sid, $token);

        // Envoi du message SMS
        $message = $client->messages->create(
            $telephone, // Numéro de téléphone destinataire
            array(
                'from' => $twilio_number, // Numéro Twilio
                'body' => 'Votre code secret pour réinitialiser votre mot de passe est : ' . $secret_code
            )
        );

        // Redirection vers la page pour entrer le code secret
        header('Location: enter_code.php');
        exit;
    } else {
        // Numéro de téléphone invalide, redirige vers la page de départ avec un message d'erreur
        header('Location: verify_email.html?error=invalid_phone');
        exit;
    }
} else {
    // Redirection vers la page de départ si les paramètres GET ne sont pas corrects
    header('Location: verify_email.html');
    exit;
}
?>
