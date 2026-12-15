<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">

</head>
<body>
<div class="container">
<h2>Change Password</h2>
    <?php
    // Affiche un message de succès ou d'erreur après la soumission du formulaire
    if (isset($_GET['error']) && $_GET['error'] == 'password_mismatch') {
        echo '<p style="color: red;">Passwords do not match.</p>';
    } elseif (isset($_GET['success']) && $_GET['success'] == 'password_changed') {
        echo '<p style="color: green;">Password changed successfully.</p>';
       
    }
    ?>
    
  
    <form action="update_password.php" method="POST">
        <label for="new_password">Enter your new password:</label><br>
        <input type="password" id="new_password" name="new_password" required><br><br>
        <label for="confirm_password">Confirm your new password:</label><br>
        <input type="password" id="confirm_password" name="confirm_password" required><br><br>
        <button type="submit">Change Password</button>
    </form>

    </div>
    <a href="./sign in up.php" class="back-button"><i class="fas fa-arrow-left"></i></a>

    <style>
        /* Styles personnalisés */
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f0f0f0; /* Couleur de fond de la page */
            display: flex; /* Utilisation de Flexbox */
            align-items: center; /* Centrer verticalement */
            justify-content: center; /* Centrer horizontalement */
            height: 100vh; /* Hauteur de l'écran */
        }
        .container {
            max-width: 400px; /* Largeur maximale du contenu */
            padding: 20px;
            border-radius: 10px; /* Bordures arrondies */
            background-color: #fff; /* Couleur de fond du formulaire */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Ombre légère */
        }
        h2 {
            color: #333;
            text-align: center;
        }
        p {
            color: #666;
            text-align: center;
        }
        form {
            margin-top: 20px;
        }
        label {
            font-weight: bold;
        }
        input[type="text"] {
            width: calc(100% - 22px); /* Largeur du champ de texte */
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            width: 100%;
            background-color: #007bff;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
         /* Style pour le bouton de retour */
         .back-button {
            position: fixed;
            bottom: 80px; /* Ajustez la distance par rapport au bas de la fenêtre */
            right: 20px;
            background-color: #007bff; /* Couleur bleue */
            color: #fff; /* Couleur blanche */
            width: 50px;
            height: 50px;
            border-radius: 50%;
            text-align: center;
            line-height: 50px;
            text-decoration: none;
            font-size: 24px;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .back-button:hover {
            background-color: #0056b3; /* Couleur bleue plus foncée au survol */
        }
    </style>
       
        

</body>
</html>
