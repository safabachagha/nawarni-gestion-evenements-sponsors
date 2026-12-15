<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../controller/SponsorsC.php';

$sponsorsC = new SponsorsC();
$sponsors = $sponsorsC->afficheSponsors();

// Vérifie si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['idSp']) && isset($_POST['search'])) {
        $idSp = $_POST['idSp'];
        $list = $sponsorsC->afficheEvenements($idSp);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche de sponsors et d'événements associés</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
         
            background-image: url(assets/images/eve.png);
            background-size: cover; /* Ajustez la taille de l'image pour couvrir tout l'élément body */
            background-position: center; /
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color:  #a1f2e3;
            text-align: center;
        }

        form {
            margin-bottom: 20px;
            color:  #5D87FF;
        }

        label {
            font-weight: bold;
        }

        select {
            padding: 8px;
            margin: 5px 0;
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type="submit"] {
            padding: 10px 20px;
            background-color: #a1f2e3;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #ddebff;
        }

        .alert {
            padding: 15px;
            background-color: #fdd0c4;
            color: white;
            border-radius: 4px;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
           
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #fdd0c4;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Recherche de sponsors et d'événements associés</h1>
        <form action="" method="POST">
            <label for="sponsor">Sélectionnez un sponsor :</label>
            <select name="idSp" id="sponsor">
                <?php foreach ($sponsors as $sponsor) : ?>
                    <option value="<?= $sponsor['idSp'] ?>"><?= $sponsor['nomSp'] ?></option>
                <?php endforeach; ?>
            </select>
            <input type="submit" value="Rechercher" name="search">
        </form>

        <?php if (isset($list) && !empty($list)) : ?>
            <h2>Événements correspondant au sponsor sélectionné :</h2>
            <table>
                <tr>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>Nombre de places</th>
                    <th>Durée</th>
                    <th>Heure</th>
                    <th>Lieu</th>
                    <th>Image</th>
                </tr>
                <?php foreach ($list as $evenement) : ?>
                    <tr>
                        <td><?= $evenement['nomEv'] ?></td>
                        <td><?= $evenement['prixEv'] ?> dt</td>
                        <td><?= $evenement['descriptionEv'] ?></td>
                        <td><?= $evenement['dateEv'] ?></td>
                        <td><?= $evenement['nombreDePlacesEv'] ?></td>
                        <td><?= $evenement['dureeEv'] ?></td>
                        <td><?= $evenement['heureEv'] ?></td>
                        <td><?= $evenement['lieuEv'] ?></td>
                        <td><img src="<?= $evenement['imageEv'] ?>" alt="Image de l'événement" style="max-width: 100px; max-height: 100px;"></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else : ?>
            <div class="alert">Aucun événement trouvé pour ce sponsor.</div>
        <?php endif; ?>
    </div>
</body>
</html>
