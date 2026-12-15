<?php
// Inclure le fichier contenant la classe userC
include __DIR__ . '/../controller/userC.php';

// Instancier la classe userC
$userC = new userC();
$currentPage = isset($_GET['page']) ? $_GET['page'] : 1;
// Initialiser une variable pour stocker les résultats
$result = [];

// Vérifier si le formulaire de tri est soumis
if (isset($_POST['tri'])) {
    // Appeler la méthode trierUtilisateursParNom pour récupérer les utilisateurs triés
    $result = $userC->trierUtilisateursParNom();
} else {
    // Si le formulaire n'est pas soumis, récupérer les utilisateurs normalement
    if (method_exists($userC, 'listusers')) {
        // Appeler la méthode listusers() pour récupérer les utilisateurs
        $result = $userC->listusers();
        // Inverser l'ordre des utilisateurs
        $result = array_reverse($result);
    } else {
        // Si la méthode n'existe pas, initialiser $result à un tableau vide
        $result = [];
    }
}

// Initialiser une variable pour stocker l'utilisateur trouvé par ID
$userFound = null;

// Initialiser une variable pour stocker le message d'erreur
$errorMsg = '';

// Vérifier si un ID utilisateur a été soumis via le formulaire de recherche
if(isset($_POST['idUtilisateur'])) {
    // Appeler la fonction chercheruser pour rechercher l'utilisateur par son ID
    $userFound = $userC->chercheruser($_POST['idUtilisateur']);
    // Vérifier si l'utilisateur a été trouvé
    if ($userFound) {
        // Vérifier si l'utilisateur est sur la page actuelle
        $key = array_search($userFound, $result);
        if ($key !== false) {
            // Déplacer l'utilisateur trouvé au début de la liste
            unset($result[$key]);
            array_unshift($result, $userFound); // Insérer au début du tableau
        } else {
            // L'utilisateur n'est pas sur la page actuelle, rechercher dans toutes les pages
            $allUsers = $userC->listusers(); // Récupérer tous les utilisateurs
            $key = array_search($userFound, $allUsers); // Rechercher l'utilisateur dans tous les utilisateurs
            if ($key !== false) {
                // Calculer la page où l'utilisateur est trouvé
                $usersPerPage = 5;
                $page = ceil(($key + 1) / $usersPerPage);
                // Rediriger vers la page où l'utilisateur est trouvé
                header("Location: ?page=$page");
                exit(); // Arrêter l'exécution du script
            } else {
                // L'utilisateur n'existe pas du tout
                $errorMsg = 'Cet utilisateur n\'existe pas.';
            }
        }
    } else {
        // Définir le message d'erreur si l'utilisateur n'est pas trouvé
        $errorMsg = 'Cet utilisateur n\'existe pas.';
    }
}

// Nombre d'utilisateurs par page
$usersPerPage = 4;
// Nombre total d'utilisateurs
$totalUsers = count($result);
// Nombre total de pages
$totalPages = ceil($totalUsers / $usersPerPage);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Utilisateurs</title>
    <style>
        /* Ajoutez ici vos styles CSS */
        .container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #dddddd;
            transition: all 0.3s ease;
        }

        th {
            background-color: #f2f2f2;
        }

        button {
            padding: 8px 16px;
            margin-right: 8px;
            border: none;
            border-radius: 4px;
            background-color: #007bff;
            color: #fff;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button a {
            text-decoration: none;
            color: #fff;
        }

        button:hover {
            background-color: #0056b3;
        }

        tr:hover {
            background-color: #e0f0ff; /* Changer la couleur de fond au survol */
            transform: scale(1.02);
            transition: all 0.3s ease;
        }

        .highlight {
            background-color: #ffcccc; /* Rouge clair */
            font-weight: bold;
        }

        .actionsHeader {
            min-width: 200px; /* Vous pouvez ajuster cette valeur selon vos besoins */
            width: 210px; /* Largeur fixe */
        }
        .columnHeader {
            min-width: 140px; /* Vous pouvez ajuster cette valeur selon vos besoins */
            width: 100px; /* Largeur fixe */
        }
        .numberHeader {
            min-width: 60px; /* Vous pouvez ajuster cette valeur selon vos besoins */
            width: 60px; /* Largeur fixe */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            table-layout: fixed; /* Fixe la largeur de la table */
           
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #dddddd;
            transition: all 0.3s ease;
            word-wrap: break-word; /* Permet au contenu de passer à la ligne si nécessaire */
        }

        /* Style pour la pagination */
        .pagination {
            margin-top: 20px;
            text-align: center;
        }

        .pagination button {
            padding: 5px 10px;
            margin: 0 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            cursor: pointer;
            background-color: #f9f9f9;
        }

        .pagination button.active {
            background-color: #007bff;
            color: #fff;
            border: 1px solid #007bff;
        }

        .sub-menu {
    display: none;
    position: absolute;
    background-color: #fff;
    border: 1px solid #ddd;
    padding: 10px;
    z-index: 1;
}

li:hover .sub-menu {
    display: block;
}

.sub-menu ul {
    list-style-type: none;
    padding: 0;
    margin: 0;
}

.sub-menu ul li {
    padding: 8px 0;
}

.sub-menu ul li a {
    color: #000;
    text-decoration: none;
}

.sub-menu ul li a:hover {
    color: #007bff;
}

.button-container {
    display: flex; /* Utiliser Flexbox */
    justify-content: center; /* Aligner les éléments horizontalement au centre */
}

.button-container div {
    margin-right: 8px; /* Marge entre les boutons */
}

.btn-accept, .btn-refuse , .btn-refuse1, .btn-tri{
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    color: #fff;
    cursor: pointer;
    transition: background-color 0.3s ease;
    text-decoration: none; /* Supprimer la décoration de lien par défaut */
}

.btn-accept {
    background-color: #007bff; /* Bleu */
}

.btn-refuse {
    background-color: #dc3545; /* Rouge */
}

.btn-accept:hover {
    background-color: #0056b3; /* Bleu foncé au survol */
}

.btn-refuse:hover {
    background-color: #c82333; /* Rouge foncé au survol */
}
.btn-refuse1, .btn-tri {
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    color: #fff;
    cursor: pointer;
    background-color: #dc3545; /* Rouge */
    transition: background-color 0.3s ease;
}

.btn-refuse1:hover, .btn-tri:hover {
    background-color: #c82333; /* Rouge foncé au survol */
}


        
    </style>
</head>
<body>

<div class="container">
    <h2>Liste des Utilisateurs</h2>
    <!-- Affichage de la table -->
    <table border="1" id="userTable">
        <tr>
            <th class="numberHeader">Id</th>
            <th class="columnHeader">NOM</th>
            <th class="columnHeader">PRENOM</th>
            <th class="columnHeader" id="emailHeader">EMAIL</th>
            <th class="numberHeader">NIVEAU</th>
            <th class="columnHeader">FONCTIONNALITE</th>
            <th class="columnHeader">CIN</th>
            <th class="columnHeader">TELEPHONE</th>
            <th class="actionsHeader">Actions</th>
        </tr>

        <!-- Affichage des utilisateurs par page -->
        <?php
        // Index de départ pour l'affichage des utilisateurs
        $startIndex = ($currentPage - 1) * $usersPerPage;
        // Index de fin pour l'affichage des utilisateurs
        $endIndex = min($startIndex + $usersPerPage, $totalUsers);

        // Affichage des utilisateurs
        for ($i = $startIndex; $i < $endIndex; $i++) { ?>
            <tr <?php if ($userFound && $i === $startIndex) echo 'class="highlight"'; ?>>
                <td><?php echo $result[$i]['id'] ?></td>
                <td><?php echo $result[$i]['nom'] ?></td>
                <td><?php echo $result[$i]['prenom'] ?></td>
                <td><?php echo $result[$i]['email'] ?></td>
                <td><?php echo $result[$i]['niveau'] ?></td>
                <td><?php echo $result[$i]['fonctionalite'] ?></td>
                <td><?php echo $result[$i]['cin'] ?></td>
                <td><?php echo $result[$i]['telephone'] ?></td>
                <td class="button-container actionsContainer">
                    <?php if ($result[$i]['accept'] == 1) { ?>
                        <!-- Code HTML pour accept == 1 -->
                        <li style="list-style-type: none; ">
                            <button class="btn-refuse1"><i class="fa fa-caret-down" style="list-style-type: none;"></i> <b>Actions</b> <i class="fa fa-caret-down"></i></button>
                            <div class="sub-menu">
                                <ul>
                                    <?php if ($result[$i]['bloque'] == 1) { ?>
                                        <li><a href="../../src/html/debloqueruser.php?id=<?php echo $result[$i]['id'] ?>"><b>Débloquer</b></a></li>
                                    <?php } else { ?>
                                        <li><a href="../../src/html/bloqueruser.php?id=<?php echo $result[$i]['id'] ?>"><b>Bloquer</b></a></li>
                                    <?php } ?>
                                    <li><a href="../../src/html/updateuserback.php?id=<?php echo $result[$i]['id'] ?>"><b>Modifier</b></a></li>
                                    <li><a href="../../deleteUser.php?id=<?php echo $result[$i]['id'] ?>"><b>Supprimer</b></a></li>
                                </ul>
                            </div>
                        </li>
                    <?php } else { ?>
                        <!-- Code HTML pour accept == 0 -->
                        <div>
                            <a href="../../src/html/accepteruser.php?id=<?php echo $result[$i]['id'] ?>" class="btn-accept" onclick="hideButtons(this)"><b>Accepter</b></a>
                        </div>
                        <div>
                            <a href="../../deleteUser.php?id=<?php echo $result[$i]['id'] ?>" class="btn-refuse"><b>Refuser</b></a>
                        </div>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </table>

    <!-- Affichage de la pagination -->
    <div class="pagination">
        <?php for ($page = 1; $page <= $totalPages; $page++) { ?>
            <button <?php if ($page == $currentPage) echo 'class="active"'; ?>>
                <a href="?page=<?php echo $page; ?>"><?php echo $page; ?></a>
            </button>
        <?php } ?>
    </div>

    <div class="button-container">
        <!-- Formulaire de tri -->
        <?php if ($currentPage == 1) { ?>
            <form method="post" action="">
                <button type="submit" name="tri" class="btn-tri">Trier utilisateurs</button>
            </form>
        <?php } ?>
        <!-- Champ de recherche par ID (initialement caché) -->
        <form id="formRecherche" method="post">
            <label for="inputId"><b>ID Utilisateur:</b></label>
            <input type="text" id="inputId" name="idUtilisateur">
            <button type="submit" class="btn-refuse1">Chercher</button>
            <?php if(isset($errorMsg)): ?>
                <p style="color: red; margin-left: 15px;"><b><?php echo $errorMsg; ?></b></p>
            <?php endif; ?>
        </form>
    </div>
</div>

<script>
    function hideButtons(button) {
        // Sélectionnez les boutons "Accepter" et "Refuser" dans le conteneur du bouton cliqué
        var container = button.parentElement.parentElement;
        var acceptButton = container.querySelector('.btn-accept');
        var refuseButton = container.querySelector('.btn-refuse');

        // Masquez les boutons "Accepter" et "Refuser"
        acceptButton.style.display = 'none';
        refuseButton.style.display = 'none';
    }
</script>

</body>
</html>
