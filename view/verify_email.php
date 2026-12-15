<?php
require_once '../controller/userC.php';
session_start();


// ...
// Vérifie si l'e-mail et le numéro de téléphone sont envoyés via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email']) && isset($_POST['telephone'])) {
    // Affiche le contenu de $_POST pour vérification
    var_dump($_POST);

    // Récupération de l'e-mail et du téléphone depuis $_POST
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];

    // Stockez l'e-mail dans la session
    $_SESSION['user2'] = array('email' => $email, 'telephone' => $telephone);
    // ...




 

    // Créer une instance de la classe userC
    $userC = new userC();

    // Vérifier si un utilisateur correspondant à l'e-mail et au numéro de téléphone existe
    $user = $userC->verify_userforgetpassword($email, $telephone);

    if ($user) {
        // Redirection vers verify_phone.php avec les paramètres e-mail et téléphone
        header("Location: verify_phone.php?email=$email&telephone=$telephone");
        exit;
    } else {
       
$error_message = "Aucun utilisateur trouvé avec cet e-mail et ce numéro de téléphone.";
// Rediriger vers verify_email.html avec le message d'erreur
header("Location: verify_emailform.php?error_message=" . urlencode($error_message));
exit;

        exit;
    }
} else {
    // Redirection vers la page de départ si les données POST ne sont pas correctes
    header('Location:verify_emailform.php');
    exit;
}
?>
<?php

