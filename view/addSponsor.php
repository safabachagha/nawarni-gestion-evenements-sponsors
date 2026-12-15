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
        
        <h5 class="card-title fw-semibold mb-4">......</h5>
      

        <?php
// Vérifie si le formulaire est soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérifie si tous les champs sont présents
    if (isset($_POST['nom']) && isset($_FILES['imageSp']) && isset($_POST['montant']) && isset($_POST['contact']) && isset($_POST['adresse'])) {
        // Inclure le fichier de configuration et la classe SponsorsC
        require_once __DIR__ . '/../config.php';
        require_once __DIR__ . '/../controller/SponsorsC.php';
        // Assurez-vous que le chemin vers la classe Sponsors est correct
        require_once __DIR__ . '/../model/Sponsors.php';

        // Récupérer les informations sur l'image téléchargée
        $imageName = $_FILES['imageSp']['name'];
        $imageTmpName = $_FILES['imageSp']['tmp_name'];
        $imageSize = $_FILES['imageSp']['size'];
        $imageError = $_FILES['imageSp']['error'];

        // Vérifie si aucune erreur n'est survenue lors du téléchargement de l'image
        if ($imageError === UPLOAD_ERR_OK) {
            // Définir le chemin de destination pour l'image téléchargée
            $uploadDirectory = realpath(__DIR__ . '/../assets/images/');
            $imagePath = 'assets/images/' . $imageName; // Chemin relatif

            // Déplacer l'image téléchargée vers le dossier de destination
            if (move_uploaded_file($imageTmpName, $uploadDirectory . $imageName)) {
                // Créer un nouvel objet Sponsors en passant null pour l'identifiant car il sera généré automatiquement
                $sponsor = new Sponsor(null, $_POST['nom'], $imagePath, $_POST['montant'], $_POST['contact'], $_POST['adresse']); // Assurez-vous d'utiliser le bon espace de noms pour la classe Sponsors

                // Créer une instance de SponsorsC
                $sponsorsC = new SponsorsC();

                // Ajouter le sponsor à la base de données en passant l'objet Sponsors
                $sponsorsC->addSponsor($sponsor);

                // Rediriger l'utilisateur vers une page appropriée
                header("Location: ../view/html/backofficeEv.php");
                exit();
            } else {
                echo "Une erreur est survenue lors du déplacement de l'image.";
            }
        } else {
            // En cas d'erreur lors du téléchargement de l'image
            echo "Une erreur est survenue lors du téléchargement de l'image.";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter un sponsor</title>
    <link rel="shortcut icon" type="image/png" href="../assets/images/logos/dark-logo.png" />
    
    <link rel="stylesheet" href="assets/css/styles.css" />
    <link rel="stylesheet" href="assets/css/styles.min.css" />

    <style>
       body {
            
            

            background-image: url(assets/images/eve.png);
            background-size: 138%; /* Reduire légèrement la taille de l'image de fond */
            background-repeat: no-repeat;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .sponsor-form {
            max-width: 600px;
            margin: 10px auto;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
        }

        .sponsor-form label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }

        .sponsor-form input[type="text"],
        .sponsor-form input[type="file"] {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }

        .sponsor-form input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            font-size: 18px;
            cursor: pointer;
        }

        .sponsor-form input[type="submit"]:hover {
            background-color: #0056b3;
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
    height: 800px; /* ajustez la valeur de la hauteur selon vos besoins */
}

    </style>
</head>

<body>
<div class="arrow-container">
        <a href="../view/html/backofficeEv.php" style="text-decoration: none;">
            <button class="arrow-button">&larr;</button>
        </a>
    </div>
    <h5 class="card-title fw-semibold mb-4"></h5>
    <form class="sponsor-form" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
        <label for="nom">Nom:</label><br>
        <input type="text" id="nom" name="nom">
        <br>
        <span id="erreurNom" class="erreur" style="color: red;"></span><br>
        
        <label for="imageSp">Image:</label><br>
        <input type="file" id="imageSp" name="imageSp">
        <span id="erreurImageSp" class="erreur" style="color: red;"></span><br>
        
        <label for="montant">Montant:</label><br>
        <input type="text" id="montant" name="montant">
        <br>
        <span id="erreurMontant" class="erreur" style="color: red;"></span><br>
 
        <label for="contact">Contact:</label><br>
        <input type="text" id="contact" name="contact">
        <br>
        <span id="erreurContact" class="erreur" style="color: red;"></span><br>
        
        <label for="adresse">Adresse:</label><br>
        <input type="text" id="adresse" name="adresse">
        <span id="erreurAdresse" class="erreur" style="color: red;"></span><br>
        
        <input type="submit" value="Ajouter un sponsor">
        <h5><span id="erreurChamps" style="color: red;"></span><br></h5>
        <br>
    </form>
    <script>
    function validateForm() {
    var nom = document.getElementById("nom").value;
    var imageSp = document.getElementById("imageSp").value;
    var montant = document.getElementById("montant").value;
    var contact = document.getElementById("contact").value;
    var adresse = document.getElementById("adresse").value;
    var isValid = true;

    // Vérification de la longueur du nom
    if (nom.length > 15) { 
        document.getElementById("erreurNom").textContent = "Le nom ne doit pas dépasser 15 caractères.";
        isValid = false;
    } else {
        document.getElementById("erreurNom").textContent = ""; 
    }

    // Vérification de la présence de l'image
    if (imageSp === "") {
        document.getElementById("erreurImageSp").textContent = "Veuillez sélectionner une image.";
        isValid = false;
    } else {
        // Vérification de l'extension de l'image
        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
        if (!allowedExtensions.exec(imageSp)) {
            document.getElementById("erreurImageSp").textContent = "L'image doit être de type PNG ou JPEG.";
            isValid = false;
        } else {
            document.getElementById("erreurImageSp").textContent = "";
        }
    }

    // Vérification de la longueur et du format du contact
    if (contact.length !== 8 || isNaN(contact)) {
        document.getElementById("erreurContact").textContent = "Le contact doit être un numéro de 8 chiffres.";
        isValid = false;
    } else {
        document.getElementById("erreurContact").textContent = "";
    }

    if (montant !== "") {
        var montantPattern = /^[0-9.]+$/;
        if (!montantPattern.test(montant)) {
            document.getElementById("erreurMontant").textContent = "Le montant doit contenir uniquement des chiffres et des points.";
            isValid = false;
        } else {
            document.getElementById("erreurMontant").textContent = "";
        }
    }

    // Vérification de la présence de tous les champs
    if (nom === "" || imageSp === "" || montant === "" || contact === "" || adresse === "") {
        document.getElementById("erreurChamps").textContent = "Veuillez remplir tous les champs du formulaire.";
        isValid = false;
    } else {
        document.getElementById("erreurChamps").textContent = "";
    }

    return isValid;
}
</script>
    
    
    
    

</body>
</html>



         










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