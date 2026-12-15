<?php
include '../controller/userC.php';
require_once "../model/user.php";

session_start();

// Vérification si l'utilisateur est connecté
if(isset($_SESSION['user'])) {
    // Récupération du nom et du prénom de l'utilisateur à partir de la session
    $user = $_SESSION['user'];
    $nom = $user['nom'];
    $prenom = $user['prenom'];
    $cin = $user['cin'];
    $email = $user['email'];
    $mdp = $user['mdp'];
    $id = $user['id'];
    $niveau = $user['niveau'];
    $fonctionalite = $user['fonctionalite'];
    $telephone = $user['telephone'];


}

$userC = new userC();
$result = $userC->getuser($id);

if (isset($nom, $prenom, $email, $mdp ,$telephone)) {
    if (!empty($nom) && !empty($prenom) && !empty($email)  && !empty($telephone)) {
        // Récupérer les données du formulaire
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $email = $_POST['email'];
        $mdp = $_POST['mdp'];
        $cin = $_POST['cin'];
        $telephone = $_POST['telephone'];

        // Créer un nouvel objet User avec les données du formulaire
        $user = new User($nom, $prenom, $email,$mdp,$niveau,$fonctionalite , $cin,$telephone, $id);

        // Mettre à jour le profil de l'utilisateur
        $userC->updateuser($id, $user);

        // Rediriger vers la page de profil
        header('Location: ../view/font.php');
        exit;
    }
}
?>

</body>
</html>

