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
        
        <h5 class="card-title fw-semibold mb-4"> ........</h5>
      

        <?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../controller/EvenementC.php';

// Vérifiez si l'ID de l'événement est passé en paramètre GET
if(isset($_GET['idEv'])) {
    $idEv = $_GET['idEv'];

    // Créez une instance de EvenementC
    $evenementC = new EvenementC();

    // Utilisez la méthode selectEvenement pour récupérer les détails de l'événement
    $evenement = $evenementC->selectEvenement($idEv);

    // Vérifiez si les détails de l'événement existent
    if($evenement) {
        // Vérifiez si des données sont soumises via POST
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Récupérez les données du formulaire
            $nom = $_POST['nom'];
            $description = $_POST['description'];
            $prix = $_POST['prix'];
            $date = $_POST['date'];
            $duree = $_POST['duree'];
            $heure = $_POST['heure'];
            $nombreDePlaces = $_POST['nombreDePlaces'];
            $lieu = $_POST['lieu'];

         

            // Récupérer le chemin de l'ancienne image
            $imageEv = $evenement['imageEv'];

            // Vérifier s'il y a une nouvelle image téléchargée
            if ($_FILES['nouvelleImage']['size'] > 0) {
                // Définir le nouveau chemin de l'image téléchargée
                $imageName = $_FILES['nouvelleImage']['name'];
                $imageTmpName = $_FILES['nouvelleImage']['tmp_name'];
                $imagePath = 'assets/images/' . $imageName;
                
                // Déplacer la nouvelle image téléchargée vers le dossier de destination
                move_uploaded_file($imageTmpName, __DIR__ . '/../' . $imagePath);

                // Mettre à jour le chemin de l'image
                $imageEv = $imagePath;

                // Supprimer l'ancienne image du serveur
                if (!empty($evenement['imageEv'])) {
                    unlink(__DIR__ . '/../' . $evenement['imageEv']);
                }
            }

            // Créez un objet Evenement avec les données mises à jour
            $evenementUpdated = new Evenement($idEv, $nom, $description, $prix, $date, $nombreDePlaces, $duree, $heure, $lieu, $imageEv);

            // Utilisez la méthode updateEvenement pour mettre à jour l'événement dans la base de données
            $evenementC->updateEvenement($idEv, $evenementUpdated);

            // Redirigez vers une page de confirmation ou une autre page après la mise à jour
            header("Location: ../view/html/backofficeEv.php");
            exit();
        } else {
            // Affichez le formulaire de mise à jour avec les détails de l'événement préremplis
            ?>
            <!DOCTYPE html>
            <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Modifier un événement</title>
                <link rel="stylesheet" href="../assets/css/styles.css">
              
    <style>
     
       .left-sidebar {
    height: 1600px; /* ajustez la valeur de la hauteur selon vos besoins */
}

            body {
    background-image: url(assets/images/eve.png);
    background-size: 180%; /* Reduire légèrement la taille de l'image de fond */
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
           
            right: 10px;
            z-index: 999;
            top:10px;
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

    </style>

            </head>

            <body>
            <div class="arrow-container">
        <a href="../view/html/backofficeEv.php" style="text-decoration: none;">
            <button class="arrow-button">&larr;</button>
        </a>
    </div>
                <div class="container">
                    <h2>Modifier un événement</h2>
                    <form id="updateEventForm" action="updateEvent.php?idEv=<?php echo $evenement['idEv']; ?>" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                        <label for="nom">Nom:</label><br>
                        <input type="text" id="nom" name="nom" value="<?php echo $evenement['nomEv']; ?>"><br>
                        <span id="erreurNom" style="color: red;"></span><br> <!-- Ajout du span pour afficher l'erreur -->

                        <label for="description">Description:</label><br>
                        <textarea id="description" name="description"><?php echo $evenement['descriptionEv']; ?></textarea><br>
                        <span id="erreurDescription" style="color: red;"></span><br> <!-- Ajout du span pour afficher l'erreur -->
        
                        <label for="prix">Prix:</label><br>
                        <input type="text" id="prix" name="prix" value="<?php echo $evenement['prixEv']; ?>"><br>
                        <span id="erreurPrix" style="color: red;"></span><br> <!-- Ajout du span pour afficher l'erreur -->

                        <label for="date">Date:</label><br>
                        <input type="date" id="date" name="date" value="<?php echo $evenement['dateEv']; ?>"><br>
                        <span id="erreurDate" style="color: red;"></span><br> <!-- Ajout du span pour afficher l'erreur -->

                        <label for="duree">Durée:</label><br>
                        <input type="text" id="duree" name="duree" value="<?php echo $evenement['dureeEv']; ?>"><br>
                        <span id="erreurDuree" style="color: red;"></span><br> <!-- Ajout du span pour afficher l'erreur -->

                        <label for="heure">Heure:</label><br>
                        <input type="text" id="heure" name="heure" value="<?php echo $evenement['heureEv']; ?>"><br>

                        <label for="nombreDePlaces">Nombre de places:</label><br>
                        <input type="number" id="nombreDePlaces" name="nombreDePlaces" value="<?php echo $evenement['nombreDePlacesEv']; ?>"><br>

                        <label for="lieu">Lieu:</label><br>
                        <div class="lieu-options">
                            <div class="lieu-option">
                                <input type="radio" id="en-ligne" name="lieu" value="En ligne" <?php if($evenement['lieuEv'] == 'En ligne') echo 'checked'; ?>>
                                <label for="en-ligne">En ligne</label>
                            </div>
                            <div class="lieu-option">
                                <input type="radio" id="presentiel" name="lieu" value="Présentiel" <?php if($evenement['lieuEv'] == 'Présentiel') echo 'checked'; ?>>
                                <label for="presentiel">Présentiel</label>
                            </div>
                        </div>

                        <?php if (!empty($evenement['imageEv'])) : ?>
                            <label for="ancienneImage">Ancienne Image:</label><br>
                            <img id="ancienneImagePreview" src="assets/images/<?php echo basename($evenement['imageEv']); ?>" alt="Ancienne image" style="max-width: 200px;"><br>
                        <?php endif; ?>

                        <label for="nouvelleImage">Nouvelle Image:</label><br>
                        <input type="file" id="nouvelleImage" name="nouvelleImage" onchange="previewNewImage(event)"><br>
                        <br>
                        <input type="submit" value="Modifier">
                        <br>
                        <h5><span id="erreurChamps" style="color: red;"></span><br></h5>
                    </form>
                </div>

                <script>
                    function previewNewImage(event) {
                        var input = event.target;
                        var reader = new FileReader();
                        reader.onload = function(){
                            var img = document.getElementById('ancienneImagePreview'); // Remplace l'id de l'ancienne image par l'id de la nouvelle image
                            img.src = reader.result;
                        };
                        reader.readAsDataURL(input.files[0]);
                        document.getElementById('nouvelleImagePreview').style.display = 'block'; // Affiche l'aperçu de la nouvelle image
                    }

                    function validateForm() {
                        var nom = document.getElementById("nom").value;
                        var description = document.getElementById("description").value;
                        var prix = document.getElementById("prix").value;
                        var date = document.getElementById("date").value;
                        var duree = document.getElementById("duree").value;
                        var heure= document.getElementById("heure").value;
                        var places = document.getElementById("nombreDePlaces").value;
                        var lieu = document.querySelector('input[name="lieu"]:checked');
                        var isValid = true;

                        if (nom.length > 15) { 
                            document.getElementById("erreurNom").textContent = "Le nom ne doit pas dépasser 15 caractères.";
                            isValid = false;
                        } else {
                            document.getElementById("erreurNom").textContent = ""; 
                        }

                        if (description.length > 80) {
                            document.getElementById("erreurDescription").textContent = "La description ne doit pas dépasser 60 caractères.";
                            isValid = false;
                        } else {
                            document.getElementById("erreurDescription").textContent = ""; // Effacer le message d'erreur s'il est valide

                        }

                       if (prix.length > 5 || isNaN(parseFloat(prix))) {
    document.getElementById("erreurPrix").textContent = "Le prix doit ne doit pas dépasser 5 caractères.";
    isValid = false;
} else {
    document.getElementById("erreurPrix").textContent = ""; // Effacer le message d'erreur s'il est valide
}


                        if (date.substring(0, 4) !== "2024") {
                            document.getElementById("erreurDate").textContent = "La date doit être pour l'année 2024.";
                            isValid = false;
                        } else {
                            document.getElementById("erreurDate").textContent = ""; // Effacer le message d'erreur s'il est valide
                        }
                        if (duree.length !== 1 || isNaN(duree)) {
                            document.getElementById("erreurDuree").textContent = "La durée doit être un seul chiffre.";
                            isValid = false;
                        } else {
                            document.getElementById("erreurDuree").textContent = ""; // Effacer le message d'erreur s'il est valide
                        }

                        if (nom === "" || description === "" || prix === "" || date === "" || duree  === "" || heure === "" || places === "" || !lieu) {
                            // Affiche un message d'erreur
                            document.getElementById("erreurChamps").textContent = "Veuillez remplir tous les champs du formulaire.";
                            isValid = false;
                        } else {
                            // Efface le message d'erreur s'il est valide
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
        // L'événement avec l'ID spécifié n'existe pas
        echo "L'événement avec l'ID spécifié n'existe pas.";
    }
} else {
    // L'ID de l'événement n'est pas passé en paramètre GET
    echo "ID de l'événement non spécifié.";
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