<?php
// Démarrer la session
session_start();

// Inclure les fichiers nécessaires

require_once __DIR__ . '/../controller/UserC.php';
require_once __DIR__ . '/../controller/EvenementC.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user'])) {
    // Redirection vers la page de connexion si l'utilisateur n'est pas connecté
    header('Location: login.php');
    exit;
}

// Créer une instance de la classe EvenementC pour manipuler les événements
$evenementController = new EvenementC();

// Récupérer les participants et les événements auxquels ils participent
$participants = $evenementController->listParticipantsAndEvents();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des participants et des événements</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <style>
        /* Styles personnalisés */
        body {
            background-image: url(assets/images/eve.png);
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;

        }
        .container {
            margin-top: 50px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease, slideDown 1s ease;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
            transition: background-color 0.3s ease;
        }
        th {
            background-color: #007bff;
            color: #fff;
            font-weight: bold;
            text-transform: uppercase;
        }
        th:hover {
            background-color: #0056b3;
            transition: background-color 0.3s ease;
        }
        tr:hover {
            background-color: #e9ecef;
            transition: background-color 0.3s ease;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
      
        
    </style>
</head>
<body>
    <div class="container">
        <h1 style="color: #92d0d4;">Liste des participants</h1>
        <table class="table">
            <thead>
                <tr>
                    <th style="background-color: #d9f8f3;">Nom Participant</th>
                    <th style="background-color:  #d9f8f3;">Prénom Participant</th>
                    <th style="background-color:  #d9f8f3;">Fonctionnalité</th>
                    <th style="background-color:  #d9f8f3;">CIN</th>
                    <th style="background-color:  #d9f8f3;">Numéro de Téléphone</th>
                    <th style="background-color:  #d9f8f3;">Nom Evénement</th>
                    <th style="background-color:  #d9f8f3;">Date Evénement</th>
                    <th style="background-color:  #d9f8f3;">Prix Evénement</th>
                    <th style="background-color:  #d9f8f3;">Date Inscription</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($participants as $participant): ?>
                <tr class="table-row">
                    <td><?php echo $participant['nomParticipant']; ?></td>
                    <td><?php echo $participant['prenomParticipant']; ?></td>
                    <td><?php echo $participant['fonctionParticipant']; ?></td>
                    <td><?php echo $participant['cinParticipant']; ?></td>
                    <td><?php echo $participant['telephoneParticipant']; ?></td>
                    <td><?php echo $participant['nomEvenement']; ?></td>
                    <td><?php echo $participant['dateEvenement']; ?></td>
                    <td><?php echo $participant['prixEvenement']; ?></td>
                    <td><?php echo $participant['dateInscription']; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
