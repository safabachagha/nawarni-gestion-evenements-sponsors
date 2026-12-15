<?php
// Démarrer la session
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    // Redirection vers la page de connexion si l'utilisateur n'est pas connecté
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../controller/EvenementC.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['event_id'])) {
    $eventId = $_POST['event_id'];
    $userId = $_SESSION['user']['id']; // Utiliser l'identifiant d'utilisateur à partir de la session
    $userName = $_SESSION['user']['nom']; // Récupérer le nom de l'utilisateur à partir de la session

    $eventcontroller = new EvenementC();

    // Récupérer les détails de l'événement
    $evenement = $eventcontroller->getEvenementById($eventId);

    // Vérifier si l'événement existe
    if ($evenement) {
        // Vérifier si l'utilisateur existe dans la base de données
        if ($eventcontroller->checkUserIdExists($userId)) {
            // Vérifier si le nombre de places disponibles est supérieur à zéro et si la date de l'événement est postérieure à la date actuelle
            if ($evenement['nombreDePlacesEv'] > 0 && strtotime($evenement['dateEv']) > time()) {
                // Participer à l'événement
                $eventcontroller->participerEvenement($eventId, $userId);

                // Afficher le reçu d'inscription personnalisé
                ?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reçu d'inscription à l'événement</title>
    <!-- Ajouter la bibliothèque Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            position: relative; /* Ajout pour positionner le logo */
            border: 2px solid #bd3f2e; /* Ajout pour encadrer le reçu */
        }
        .logo {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        .logo img {
            max-width: 100px;
        }
        h1 {
            color: #2bbea6;
            text-align: center;
            margin-bottom: 20px;
        }
        ul {
            list-style-type: none;
            padding: 0;
        }
        ul li {
            margin-bottom: 10px;
        }
        .download-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            background-color: #2bbea6;
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            border: 1px solid #bd3f2e; /* Ajout pour encadrer le bouton */
            transition: background-color 0.3s ease;
        }
        .download-link:hover {
            background-color: #41989e;
        }
        .download-link i {
            margin-right: 5px;
        }
        .encouragement {
            text-align: center;
            font-size: 18px;
            color:#bd3f2e;
            margin-bottom: 20px;
        }
        .h4 {
            text-align: center;
            margin-bottom: 10px;
            color:#41989e;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="assets/images/logos/dark-logo.png" alt="Logo de votre site">
        </div>
        <h1>Bienvenue <?php echo $userName; ?> à <?php echo $evenement['nomEv']; ?></h1>
        <h4>Merci <?php echo $userName; ?> de vous être inscrit à cet événement. Voici les détails :</h4>
        <ul>
            <li><strong>Nom de l'événement :</strong> <?php echo $evenement['nomEv']; ?></li>
            <li><strong>Prix :</strong> <?php echo $evenement['prixEv']; ?> DT</li>
            <!-- Formater la date au format jour/mois/année -->
            <li><strong>Date :</strong> <?php echo date('d/m/Y', strtotime($evenement['dateEv'])); ?></li>
            <!-- Formater l'heure au format heures:minutes -->
            <li><strong>Heure :</strong> <?php echo date('H:i', strtotime($evenement['heureEv'])); ?></li>
            <li><strong>Lieu :</strong> <?php echo $evenement['lieuEv']; ?></li>
            <h4 class="encouragement">Rejoignez-nous pour une expérience inoubliable !</h4>
        </ul>
        <!-- Ajouter une icône de téléchargement -->
        <a class="download-link" href="generateReceipt.php?event_id=<?php echo $eventId; ?>&user_id=<?php echo $userId; ?>">
            <i class="fas fa-download"></i> Télécharger le reçu
        </a>
    </div>
</body>
</html>



                <?php
                exit();
            } else {
                // Afficher un message d'erreur si le nombre de places est épuisé ou si la date de l'événement est passée
                echo "<script>alert('Le nombre de places est épuisé ou la date de l'événement est passée.');</script>";
            }
        } else {
            // Afficher un message d'erreur si l'utilisateur n'existe pas
            echo "<script>alert('L\'identifiant utilisateur n\'existe pas.');</script>";
            // Rediriger vers la page listEvent.php
            echo "<script>window.location.href = 'listEvent.php';</script>";
            exit();
        }
    } else {
        // Afficher une alerte indiquant que l'identifiant de l'événement n'existe pas, puis rediriger vers la page listEvent.php
        echo "<script>alert('L\'identifiant de l\'événement n\'existe pas.');";
        echo "window.location.href = 'listEvent.php';</script>";
        exit();
    }
} else {
    // Rediriger l'utilisateur vers la page d'accueil si le formulaire n'a pas été soumis ou si l'ID de l'événement est manquant
    header("Location: index.php");
    exit();
}
?>
