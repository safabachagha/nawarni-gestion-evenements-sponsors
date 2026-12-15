<?php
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
    $telephone=$user['telephone'];

    // Affichage du nom et du prénom de l'utilisateur
   // echo "Bonjour $prenom $nom";
} else {
 if (!isset($_SESSION['user']) || $_SESSION['user'] === null) {
    // Redirection vers la page de connexion si l'utilisateur n'est pas connecté
    header('Location:login.php');
    exit;
}}

// Récupérer l'identifiant de l'utilisateur à partir de la session
$userId = $_SESSION['user']['id'];

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des événements</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <style>
        /* CSS pour le design des événements */
        .event {
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px; /* Définir une largeur fixe pour chaque événement */
        }

        .event img {
            width: 100%; /* La largeur de l'image sera égale à la largeur de son conteneur parent */
            height: 200px; /* Définir une hauteur fixe pour toutes les images */
            object-fit: cover; /* Assurer que l'image couvre entièrement son conteneur */
        }

        .event-info {
            margin-top: 15px;
            background-color: white; /* Fond blanc */
            padding: 15px; /* Ajout de padding */
            border-radius: 8px; /* Coins arrondis */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Ombre */
        }

        .event-info h4 {
            margin-bottom: 10px;
            color: #a12c2f;
        }

        .event-info p {
            margin-bottom: 5px;
        }

        .event-info p.description {
            color: #4e4444d3;
        }

        .event-info button {
            background-color: #a12c2f; /* Rouge */
            color: #fff; /* Texte en blanc */
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .event-info button:disabled {
            background-color: #ccc; /* Couleur grise pour le bouton désactivé */
            cursor: not-allowed; /* Curseur non autorisé */
        }

        .event-info button:hover:not(:disabled) {
            background-color: #ce7860;
        }

        .error-message {
            color: red;
            font-size: 12px;
        }
        .avatar {
    width: 50px; /* Modifier la taille de l'image selon vos besoins */
    height: 40px; /* Modifier la taille de l'image selon vos besoins */
    border-radius: 50%; /* Pour obtenir une forme ronde */
    margin-right: 10px; /* Espacement entre l'image et le texte */
}

/* Style pour le nom de compte utilisateur */
/* Style pour le nom de compte utilisateur */
.user-profile p {
    display: inline; /* Pour que le texte apparaisse à côté de l'image */
    font-size: 18px; /* Taille de la police */
    text-transform: uppercase; /* Convertit le texte en majuscules */
}
    </style>
</head>
<body>
   <!-- Sub Header -->
   <div class="user-profile">
    <img src="../view/assets/images/profile.png" alt="Avatar" class="avatar">
    <p><b><?php echo $prenom . ' ' . $nom; ?></b></p>

</div>
  
    <center><h1>Liste des événements</h1></center>
    <div class="container">
        <div class="row">
            <?php
            // Inclure le fichier EvenementC.php
            require_once __DIR__ . '../../controller/EvenementC.php';
            // Créer une instance de la classe EvenementC
            $evenementC = new EvenementC();

            // Récupérer la liste des événements
            $listeEvenements = $evenementC->listEvenements();
            // Parcourir la liste des événements et afficher chaque événement
            foreach ($listeEvenements as $evenement) {
                ?>
                <div class="col-lg-4">
                    <div class="event">
                        <img src="<?php echo $evenement->getImageEv(); ?>" alt="Image événement">
                        <div class="event-info">
                            <h4><?php echo $evenement->getNomEv(); ?></h4>
                            <p class="description"><?php echo $evenement->getDescriptionEv(); ?></p>
                            <p><strong>Nombres De Places:</strong> <?php echo $evenement->getNombreDePlacesEv(); ?></p>
                            <p><strong>Prix:</strong> <?php echo $evenement->getPrixEv(); ?></p>
                            <p><strong>Date:</strong> <?php echo $evenement->getDateEv(); ?></p>
                            <p><strong>Heure:</strong> <?php echo $evenement->getHeureEv(); ?></p>
                            <p><strong>Lieu:</strong> <?php echo $evenement->getLieuEv(); ?></p>

                            <?php
                            // Vérifier si le bouton doit être désactivé
                            $disabled = ($evenement->getNombreDePlacesEv() == 0 || strtotime($evenement->getDateEv()) < strtotime(date('Y-m-d'))) ? 'disabled' : '';
                            ?>
                            <form id="participate_form_<?php echo $evenement->getIdEv(); ?>" action="participateEvent.php" method="post" onsubmit="return validateForm('<?php echo $evenement->getIdEv(); ?>')">
                                <input type="hidden" name="event_id" value="<?php echo $evenement->getIdEv(); ?>">
                                <!-- Utiliser l'identifiant d'utilisateur à partir de la session -->
                                <input type="hidden" name="user_id" value="<?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : ''; ?>">
                                <button type="submit" name="participate" class="custom-btn" <?php echo $disabled; ?>>Participer à cet événement</button>
                                <div id="error_message_<?php echo $evenement->getIdEv(); ?>" class="error-message"></div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>

   
</body>
</html>
