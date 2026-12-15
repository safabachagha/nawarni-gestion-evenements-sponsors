<!-- Sidebar Start -->
 <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div>
                <div class="brand-logo d-flex align-items-center justify-content-between">
                    <a href="./index.html" class="text-nowrap logo-img">
                        <img src="assets/images/logos/dark-logo.png" width="180" alt="" />
                        <link rel="shortcut icon" type="image/png" href="../assets/images/logos/dark-logo.png" />
    <link rel="stylesheet" href="assets/css/styles.css" />
    <link rel="stylesheet" href="assets/css/styles.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
                    </a>
                    <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                        <i class="ti ti-x fs-8"></i>
                    </div>
                </div>
                <!-- Sidebar navigation-->
                <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
                    <ul id="sidebarnav">
                        <li class="nav-small-cap">
                            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                            <span class="hide-menu">Home</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="html/index.html" aria-expanded="false">
                                <span>
                                    <i class="ti ti-layout-dashboard"></i>
                                </span>
                                <span class="hide-menu">Dashboard</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="html/backofficeEv.php" aria-expanded="false">
                                <span>
                                    <i class="ti ti-article"></i>
                                </span>
                                <span class="hide-menu">événements</span>
                            </a>
                        </li>
                    </ul>
                    <!-- End Sidebar navigation -->
                </div>
                <!-- End Sidebar scroll-->
            </aside>
            <!--  Sidebar End -->
            <!--  Main wrapper -->
            <div class="container-fluid">
        
        <h5 class="card-title fw-semibold mb-4">....... </h5>


<?php
// Vérifie si le formulaire est soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérifie si tous les champs sont présents
    if (isset($_POST['nom']) && isset($_POST['description']) && isset($_POST['prix']) && isset($_POST['date']) && isset($_POST['duree']) && isset($_POST['heure']) && isset($_POST['places']) && isset($_POST['lieu']) && isset($_FILES['imageEv']) && isset($_POST['sponsor'])) {
        // Inclure le fichier de configuration et la classe EvenementC
        require_once __DIR__ . '/../config.php';
        require_once __DIR__ . '/../controller/EvenementC.php';
        require_once __DIR__ . '/../model/Evenement.php';

        // Récupérer les informations sur l'image téléchargée
        $imageName = $_FILES['imageEv']['name'];
        $imageTmpName = $_FILES['imageEv']['tmp_name'];
        $imageSize = $_FILES['imageEv']['size'];
        $imageError = $_FILES['imageEv']['error'];

        // Vérifie si aucune erreur n'est survenue lors du téléchargement de l'image
        if ($imageError === UPLOAD_ERR_OK) {
            // Définir le chemin de destination pour l'image téléchargée
            $uploadDirectory = __DIR__ . '/assets/images/';
            $imagePath = 'assets/images/' . $imageName; // Chemin relatif

            // Déplacer l'image téléchargée vers le dossier de destination
            if (move_uploaded_file($imageTmpName, $uploadDirectory . $imageName)) {
                // Le téléchargement de l'image a réussi
                // Créer un nouvel objet Evenement en passant null pour l'identifiant car il sera généré automatiquement
                $evenement = new Evenement(null, $_POST['nom'], $_POST['description'], $_POST['prix'], $_POST['date'], $_POST['places'], $_POST['duree'], $_POST['heure'], $_POST['lieu'], $imagePath);

                // Créer une instance de EvenementC
                $evenementC = new EvenementC();

                // Ajouter l'événement à la base de données en passant l'objet Evenement
                $evenementC->addEvenement($evenement);

                // Récupérer l'ID de l'événement nouvellement inséré
                $idEv = config::getConnexion()->lastInsertId();

                // Associer le sponsor à l'événement en utilisant l'ID de l'événement
                $evenementC->associateSponsor($idEv, $_POST['sponsor']);

                // Rediriger l'utilisateur vers une page appropriée
                header("Location: ../view/html/backofficeEv.php");
                exit();
            } else {
                // En cas d'échec du téléchargement de l'image
                echo "Une erreur est survenue lors du téléchargement de l'image.";
            }
        } else {
            // En cas d'erreur lors du téléchargement de l'image
            echo "Une erreur est survenue lors du téléchargement de l'image.";
        }
    } else {
        // Rediriger l'utilisateur avec un message d'erreur si des champs sont manquants
        header("Location: addEvent.php");
        exit();
    }
}

require_once __DIR__ . '/../controller/SponsorsC.php';

// Récupérer la liste des sponsors depuis la base de données
$sponsorC = new SponsorsC();
$sponsors = $sponsorC->listSponsors();
?>

<!DOCTYPE html>
<html>

<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter un événement</title>
    <link rel="shortcut icon" type="image/png" href="../assets/images/logos/dark-logo.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css" />
    <link rel="stylesheet" href="assets/css/styles.min.css" />

    <!-- Ajouter un script JavaScript pour la validation du formulaire -->
    <script src="controleEv.js"></script>
    
    <style>
body {
    background-image: url(assets/images/eve.png);
    background-size: 150%; /* Reduire légèrement la taille de l'image de fond */
    background-repeat: no-repeat;
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}


.container {
            max-width: 600px;
            margin: 20px auto;
            padding: 10px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

.event-form {
    max-width: 600px;
    margin: 10px auto;
    padding: 20px;
    background-color: rgba(255, 255, 255, 0.8);
    border-radius: 10px;
}

.lieu-options {
            margin-bottom: 10px;
            display: flex;
            align-items: center; /* Alignement vertical */
        }

        .lieu-option {
            margin-right: 200px;
            display: flex;
            align-items: center; /* Alignement vertical */
        }

        .lieu-option label {
            margin-left: 5px;
            color: #333;
            margin-bottom: 5px; /* Ajout de marge entre les étiquettes */
        }
        .lieu-option input[type="radio"] {
            margin-right: 5px;
        }
        .arrow-container {
            position: fixed;
            top: 10px;
            right: 10px;
            z-index: 999;
        }

        /* Style du bouton de la flèche */
        .arrow-button {
            background-color: #539BFF;
            color: #ffffff;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            font-size: 24px;
            line-height: 1px;
            text-align: center;
            cursor: pointer;
            transition: background-color 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transform: rotate(180deg); /* Ajout de la rotation de 90 degrés */
        }

        /* Au survol, changer la couleur de fond du bouton */
        .arrow-button:hover {
            background-color: #316dad;}

 
            .left-sidebar {
    height: 1350px; /* ajustez la valeur de la hauteur selon vos besoins */}
    </style>


</head>

<body>
<div class="arrow-container">
        <a href="../view/html/backofficeEv.php" style="text-decoration: none;">
            <button class="arrow-button">&larr;</button>
        </a>
    </div>

    <h5 class="card-title fw-semibold mb-4">Ajouter un événement </h5>

    <form class="event-form" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">

    <label for="nom">Nom:</label><br>
        <input type="text" id="nom" name="nom"><br>
        <!-- Ajouter une balise span pour afficher les erreurs -->
        <span id="erreurNom"  style="color: red;"></span><br>
        

        <label for="description">Description:</label><br>
        <textarea id="description" name="description"></textarea><br>
        <!-- Ajouter une balise span pour afficher les erreurs -->
        <span id="erreurDescription"  style="color: red;"></span><br>


        <label for="prix">Prix:</label><br>
        <input type="text" id="prix" name="prix"><br>
        <!-- Ajouter une balise span pour afficher les erreurs -->
        <span id="erreurPrix"  style="color: red;"></span><br>

        <label for="date">Date:</label><br>
        <input type="date" id="date" name="date"><br>
        <!-- Ajouter une balise span pour afficher les erreurs -->
        <span id="erreurDate"  style="color: red;"></span><br>


        <label for="duree">Durée:</label><br>
        <input type="text" id="duree" name="duree"><br>
        <!-- Ajouter une balise span pour afficher les erreurs -->
        <span id="erreurDuree"  style="color: red;"></span><br>

        <label for="heure">Heure:</label><br>
        <input type="time" id="heure" name="heure"><br>
        <label for="places">Nombre de places:</label><br>
        <input type="number" id="places" name="places"><br>
        <label for="lieu">Lieu:</label><br>
        <div class="lieu-options">
            <div class="lieu-option">
                <input type="radio" id="en-ligne" name="lieu" value="En ligne">
                <label for="en-ligne">En ligne</label>
            </div>
            <div class="lieu-option">
                <input type="radio" id="presentiel" name="lieu" value="Présentiel">
                <label for="presentiel">Présentiel</label>
            </div>
        </div>
        <label for="sponsor">Sponsor:</label><br>
        <select name="sponsor">
            <option value="">Sélectionnez un sponsor</option>
            <?php foreach ($sponsors as $sponsor) : ?>
                <option value="<?php echo $sponsor->getIdSp(); ?>"><?php echo $sponsor->getNomSp(); ?></option>
            <?php endforeach; ?>
        </select><br>
        
        <label for="imageEv">Image:</label><br>
        <input type="file" id="imageEv" name="imageEv"><br>
        <span id="erreurImageEv" class="erreur" style="color: red;"></span><br>
        <input type="submit" value="Ajouter un événement">
        <br>
        <h5><span id="erreurChamps" style="color: red;"></span><br></h5>
    </form>
    </div>

    </form>

</body>

</div>
  </div>
</div>
<script src="../assets/libs/jquery/dist/jquery.min.js"></script>
<script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/sidebarmenu.js"></script>
<script src="../assets/js/app.min.js"></script>
<script src="../assets/libs/simplebar/dist/simplebar.js"></script>
</body>


</html>
