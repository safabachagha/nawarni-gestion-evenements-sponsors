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
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../controller/SponsorsC.php';

// Vérifiez si l'ID du sponsor est passé en paramètre GET
if(isset($_GET['idSp'])) {
    $idSp = $_GET['idSp'];

    // Créez une instance de SponsorsC
    $sponsorsC = new SponsorsC();

    // Utilisez la méthode selectSponsor pour récupérer les détails du sponsor
    $sponsor = $sponsorsC->selectSponsor($idSp);

    // Vérifiez si les détails du sponsor existent
    if($sponsor) {
        // Vérifiez si des données sont soumises via POST
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Récupérez les données du formulaire
            $nom = $_POST['nom'];
            $image = $sponsor['imageSp'];
            $montant = $_POST['montant'];
            $contact = $_POST['contact'];
            $adresse = $_POST['adresse'];

            // Récupérer le chemin de l'ancienne image
            $imageSp = $sponsor['imageSp'];

            // Vérifier s'il y a une nouvelle image téléchargée
            if ($_FILES['nouvelleImage']['size'] > 0) {
                // Définir le nouveau chemin de l'image téléchargée
                $imageName = $_FILES['nouvelleImage']['name'];
                $imageTmpName = $_FILES['nouvelleImage']['tmp_name'];
                $imagePath = 'assets/images/' . $imageName;
                
                // Déplacer la nouvelle image téléchargée vers le dossier de destination
                move_uploaded_file($imageTmpName, __DIR__ . '/../' . $imagePath);

                // Mettre à jour le chemin de l'image
                $imageSp = $imagePath;

                // Supprimer l'ancienne image du serveur
                if (!empty($sponsor['imageSp'])) {
                    unlink(__DIR__ . '/../' . $sponsor['imageSp']);
                }
            }

            // Créez un objet Sponsor avec les données mises à jour
            $sponsorUpdated = new Sponsor($idSp, $nom, $imageSp, $montant, $contact, $adresse);

            // Utilisez la méthode updateSponsor pour mettre à jour le sponsor dans la base de données
            $sponsorsC->updateSponsor($idSp, $sponsorUpdated);

            // Redirigez vers une page de confirmation ou une autre page après la mise à jour
            header("Location: ../view/html/backofficeEv.php");
            exit();
        } else {
            // Affichez le formulaire de mise à jour avec les détails du sponsor préremplis
            ?>
            <!DOCTYPE html>
            <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Modifier un sponsor</title>
                <link rel="stylesheet" href="../assets/css/styles.css">
                <!-- Ajoutez ici vos styles spécifiques -->
                <style>
       

            body {
    background-image: url(assets/images/eve.png);
    background-size: 166%; /* Reduire légèrement la taille de l'image de fond */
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

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        form {
            max-width: 600px;
    margin: 10px auto;
    padding: 20px;
    background-color: rgba(255, 255, 255, 0.8);
    border-radius: 10px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }

        input[type="text"],
        input[type="date"],
        input[type="time"],
        input[type="number"],
        textarea {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }

        textarea {
            height: 100px;
        }
       

        input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            font-size: 18px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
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
    height: 1200px; /* ajustez la valeur de la hauteur selon vos besoins */
}

    </style>
  
            </head>

            

            <body>
                
            <div class="arrow-container">
        <a href="../view/html/backofficeEv.php" style="text-decoration: none;">
            <button class="arrow-button">&larr;</button>
        </a>
    </div>
                <div class="container">
                    <h2>Modifier un sponsor</h2>
                    <form id="updateSponsorForm" action="updateSponsor.php?idSp=<?php echo $sponsor['idSp']; ?>" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                        <label for="nom">Nom:</label><br>
                        <input type="text" id="nom" name="nom" value="<?php echo $sponsor['nomSp']; ?>"><br>
                        <span id="erreurNom" class="erreur" style="color: red;"></span><br>
        

                        <label for="montant">Montant:</label><br>
                        <input type="text" id="montant" name="montant" value="<?php echo $sponsor['montantSp']; ?>"><br>
                        <span id="erreurMontant" class="erreur" style="color: red;"></span><br>

                        <label for="contact">Contact:</label><br>
                        <input type="text" id="contact" name="contact" value="<?php echo $sponsor['contactSp']; ?>"><br>
                        <span id="erreurContact" class="erreur" style="color: red;"></span><br>

                        <label for="adresse">Adresse:</label><br>
                        <textarea id="adresse" name="adresse"><?php echo $sponsor['adresseSp']; ?></textarea><br>
                        <span id="erreurAdresse" class="erreur" style="color: red;"></span><br>
        
                        <?php if (!empty($sponsor['imageSp'])) : ?>
                            <label for="ancienneImage">Ancienne Image:</label><br>
                            <img id="ancienneImagePreview" src="assets/images/<?php echo basename($sponsor['imageSp']); ?>" alt="Ancienne image" style="max-width: 200px;"><br>
                        <?php endif; ?>

                        <label for="nouvelleImage">Nouvelle Image:</label><br>
                        <input type="file" id="nouvelleImage" name="nouvelleImage" onchange="previewNewImage(event)"><br>
                        <span id="erreurImageSp" class="erreur" style="color: red;"></span><br>
                        <br>
                        <input type="submit" value="Modifier">
                        <h5><span id="erreurChamps" style="color: red;"></span><br></h5>
                    </form>
                </div>

                <script>
                    function previewNewImage(event) {
                        var input = event.target;
                        var reader = new FileReader();
                        reader.onload = function(){
                            var img = document.getElementById('ancienneImagePreview');
                            img.src = reader.result;
                        };
                        reader.readAsDataURL(input.files[0]);
                    }
                    function validateForm() {
    var nom = document.getElementById("nom").value;
    var montant = document.getElementById("montant").value;
    var contact = document.getElementById("contact").value;
    var adresse = document.getElementById("adresse").value;
    var nouvelleImage = document.getElementById("nouvelleImage").value; // Modifier l'ID du champ de nouvelle image

    var isValid = true;

    // Vérification de la longueur du nom
    if (nom.length > 15) {
        document.getElementById("erreurNom").textContent = "Le nom ne doit pas dépasser 15 caractères.";
        isValid = false;
    } else {
        document.getElementById("erreurNom").textContent = "";
    }

    // Vérification de la présence de l'image
   // Vérification de la présence de la nouvelle image
if (nouvelleImage !== "") {
    // Vérification de l'extension de l'image
    var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
    if (!allowedExtensions.exec(nouvelleImage)) {
        document.getElementById("erreurImageSp").textContent = "L'image doit être de type PNG ou JPEG.";
        isValid = false;
    } else {
        document.getElementById("erreurImageSp").textContent = "";
    }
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



    // Vérification de la longueur et du format du contact
    if (contact.length !== 8 || isNaN(contact)) {
        document.getElementById("erreurContact").textContent = "Le contact doit être un numéro de 8 chiffres.";
        isValid = false;
    } else {
        document.getElementById("erreurContact").textContent = "";
    }

    // Vérification de la longueur de l'adresse
    
    // Vérification de la présence de tous les champs
    if (nom === "" || montant === "" || contact === "" || adresse === "") {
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
            <?php
        }
    } else {
        // Le sponsor avec l'ID spécifié n'existe pas
        echo "Le sponsor avec l'ID spécifié n'existe pas.";
    }
} else {
    // L'ID du sponsor n'est pas passé en paramètre GET
    echo "ID du sponsor non spécifié.";
}
?>
        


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