
<?php session_start();

// Vérification si l'utilisateur est connecté
if(isset($_SESSION['user1'])) {
    // Récupération du nom et du prénom de l'utilisateur à partir de la session
    $user = $_SESSION['user1'];
    $nom = $user['nom'];
    $prenom = $user['prenom'];

    // Affichage du nom et du prénom de l'utilisateur
   // echo "Bonjour $prenom $nom";
} else {
  if (!isset($_SESSION['user1']) || $_SESSION['user1'] === null) {
   //Rediriger vers la page de connexion
    header('Location: loginback.php');
    exit;
}
}

// Inclure le fichier EvenementC.php
require_once __DIR__ . '/../../controller/EvenementC.php';
require_once __DIR__ . '/../../controller/SponsorsC.php';

// Créer une instance de la classe EvenementC
$evenementC = new EvenementC();

// Récupérer la liste des événements
$listeEvenements = $evenementC->listEvenements();

// Créer une instance de la classe SponsorsC
$sponsorsC = new SponsorsC();

// Récupérer la liste des sponsors
$listeSponsors = $sponsorsC->listSponsors();

// Récupérer les adresses des sponsors
$sponsorAddresses = $sponsorsC->listSponsorAddresses();

// Compter le nombre d'adresses uniques
function extractCity($address) {
  $parts = explode(',', $address);
    return trim(end($parts));
}

// Initialiser un tableau pour stocker le nombre de sponsors par ville
$cityStats = [];

// Calculer les statistiques par ville
foreach ($sponsorAddresses as $address) {
    $city = extractCity($address);
    if (!isset($cityStats[$city])) {
        $cityStats[$city] = 1;
    } else {
        $cityStats[$city]++;
    }
}
// Initialiser la variable pour stocker les données du sponsor recherché
$searchedSponsor = null;

// Vérifier si le formulaire de recherche a été soumis et si l'ID du sponsor est spécifié
if(isset($_POST['searchSubmit']) && isset($_POST['searchId'])){
    // Récupérer l'ID du sponsor soumis dans le formulaire
    $searchId = $_POST['searchId'];
    // Effectuer la recherche dans la liste des sponsors
    $searchedSponsor = $sponsorsC->selectSponsor($searchId);
    // Vérifier si le sponsor recherché existe
    if(!$searchedSponsor){
        // Si le sponsor n'existe pas, initialiser la variable $searchedSponsor à null
        $searchedSponsor = null;
        // Afficher l'alerte
        echo "<script>alert('Cet identifiant n\'existe pas.');</script>";
    }
}

//exportation PDF
function generateHTML($listeEvenements, $listeSponsors) {
    // Générer le contenu HTML
    $html = '<!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Liste des événements et des sponsors</title>
        <style>
            body {
                font-family: Arial, sans-serif;
            }
            h1 {
                color: #d8040e;
                text-align: center;
                margin-bottom: 20px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 20px;
            }
            th, td {
                padding: 10px;
                border: 1px solid #ddd;
                text-align: left;
            }
            th {
                background-color: #f2f2f2;
            }
            tr:nth-child(even) {
                background-color: #f9f9f9;
            }
        </style>
    </head>
    <body>
        <h1>Liste des événements</h1>
        <table>
            <tr>
                <th>Id</th>
                <th>Nom</th>
                <th>Image</th>
                <th>Description</th>
                <th>Prix</th>
                <th>Date</th>
                <th>Nombre de places</th>
                <th>Durée</th>
                <th>Heure</th>
                <th>Lieu</th>
            </tr>';
    foreach ($listeEvenements as $evenement) {
        $html .= '<tr>
            <td>' . $evenement->getIdEv() . '</td>
            <td>' . $evenement->getNomEv() . '</td>
            <td><img src="../' . $evenement->getImageEv() . '" alt="Image événement" width="100"></td>
            <td>' . $evenement->getDescriptionEv() . '</td>
            <td>' . $evenement->getPrixEv() . '</td>
            <td>' . $evenement->getDateEv() . '</td>
            <td>' . $evenement->getNombreDePlacesEv() . '</td>
            <td>' . $evenement->getDureeEv() . '</td>
            <td>' . $evenement->getHeureEv() . '</td>
            <td>' . $evenement->getLieuEv() . '</td>
        </tr>';
    }
    $html .= '</table>';

    $html .= '<h1>Liste des sponsors</h1>
        <table>
            <tr>
                <th>Id</th>
                <th>Nom</th>
                <th>Image</th>
                <th>Montant</th>
                <th>Contact</th>
                <th>Adresse</th>
            </tr>';
    foreach ($listeSponsors as $sponsor) {
        $html .= '<tr>
            <td>' . $sponsor->getIdSp() . '</td>
            <td>' . $sponsor->getNomSp() . '</td>
            <td><img src="../' . $sponsor->getImageSp() . '" alt="Image sponsor" width="100"></td>
            <td>' . $sponsor->getMontantSp() . '</td>
            <td>' . $sponsor->getContactSp() . '</td>
            <td>' . $sponsor->getAdresseSp() . '</td>
        </tr>';
    }
    $html .= '</table>
    </body>
    </html>';

    // Afficher le HTML généré
    echo $html;
}
if (isset($_POST['export_pdf'])) {
    generateHTML($listeEvenements, $listeSponsors);
    exit;
}
?>
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>événements</title>
    <link rel="shortcut icon" type="image/png" href="../assets/images/logos/dark-logo.png" />
    <link rel="stylesheet" href="../assets/css/styles.css" />
    <link rel="stylesheet" href="../assets/css/styles.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
       /* Styles pour le bouton suivant */
/* Styles pour le bouton suivant */
#next-button {
    background-color: #007bff; /* Couleur de fond */
    color: #fff; /* Couleur du texte */
    border: none; /* Supprimer la bordure */
    border-radius: 50%; /* Arrondir les coins pour créer un cercle */
    width: 40px; /* Largeur */
    height: 40px; /* Hauteur */
    font-size: 20px; /* Taille de la police */
    line-height: 20px; /* Hauteur de ligne égale à la hauteur du bouton pour centrer l'icône */
    cursor: pointer; /* Curseur de la souris au survol */
    transition: background-color 0.3s ease; /* Animation de transition */
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Ombre portée */
    position: relative; /* Ajouter une position relative */
}

/* Au survol, changer la couleur de fond du bouton */
#next-button:hover {
    background-color: #0056b3;
}

/* Styles pour l'icône de la flèche à l'intérieur du bouton */
#next-button i {
    vertical-align: middle; /* Aligner verticalement l'icône au centre */
}

/* Positionnement absolu de la liste des options par rapport au bouton suivant */
#next-options {
    display: none;
    position: absolute; /* Position absolue */
    top: 0; /* Aligner en haut du bouton suivant */
    right: 1px; /* Distance à droite du bouton suivant (ajustez selon vos besoins) */
    z-index: 1000; /* Assurer que la liste est au-dessus de tout le reste */
    background-color: #fff; /* Couleur de fond de la liste */
    padding: 10px; /* Ajouter un peu de marge intérieure */
    border: 1px solid #ccc; /* Ajouter une bordure */
    border-radius: 5px; /* Ajouter des coins arrondis */
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Ajouter une ombre */
}
#next-options li a:hover {
            background-color: #ffab94;
        }
       @media print {
    /* Masquer les éléments de navigation et de barre d'en-tête */
    header, nav, .btn {
        display: none !important;
    }

    /* Redimensionner les images pour mieux s'adapter à la page imprimée */
    img {
        max-width: 100%;
        height: auto;
    }

    /* Ajouter des marges pour éviter la coupe du contenu */
    body {
        margin: 20px;
    }
}

    </style>

    <!-- Inclure la bibliothèque Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>    


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Récupérer les données pour le graphique depuis PHP
            var cityStats = <?php echo json_encode($cityStats); ?>;

            // Obtenir les clés (villes) et les valeurs (nombre de sponsors) des données
            var cities = Object.keys(cityStats);
            var sponsorCounts = Object.values(cityStats);

            // Gestionnaire d'événements pour afficher les statistiques
            var statistiqueBtn = document.getElementById('statistique-btn');
            var statistiqueDetails = document.getElementById('statistiques-details');
            var chartContainer = document.getElementById('statistiques-sponsors');
            var chart = null;

            statistiqueBtn.addEventListener('click', function() {
                // Afficher ou masquer les détails statistiques
                if (statistiqueDetails.style.display === 'none') {
                    statistiqueDetails.style.display = 'block';
                    // Initialiser le graphique avec Chart.js
                    var ctx = chartContainer.getContext('2d');
                    chart = new Chart(ctx, {
                        type: 'pie',
                        data: {
                            labels: cities,
                            datasets: [{
                                label: 'Nombre de sponsors par ville',
                                data: sponsorCounts,
                                backgroundColor: [
                                    'rgba(255, 99, 132, 0.6)',
                                    'rgba(54, 162, 235, 0.6)',
                                    'rgba(255, 206, 86, 0.6)',
                                    'rgba(75, 192, 192, 0.6)',
                                    'rgba(153, 102, 255, 0.6)',
                                    'rgba(255, 159, 64, 0.6)'
                                ]
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            title: {
                                display: true,
                                text: 'Statistiques par ville des adresses des sponsors'
                            }
                        }
                    });
                } else {
                    statistiqueDetails.style.display = 'none';
                    // Détruire le graphique si déjà affiché
                    if (chart) {
                        chart.destroy();
                    }
                }
            });
        });
    </script>

    <!--  menu arrow -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var eventsDropdown = document.getElementById('events-dropdown');
            var eventsSubmenu = document.getElementById('events-submenu');

            eventsDropdown.addEventListener('click', function() {
                if (eventsSubmenu.style.display === 'block') {
                    eventsSubmenu.style.display = 'none';
                } else {
                    eventsSubmenu.style.display = 'block';
                }
            });
        });
    </script>

    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <!-- Sidebar Start -->
        <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div>
                <div class="brand-logo d-flex align-items-center justify-content-between">
                    <a href="../src/html/index.php"  class="text-nowrap logo-img">
                        <img src="../assets/images/logos/dark-logo.png" width="180" alt="" />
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
                            <a class="sidebar-link" href="../src/html/index.php" aria-expanded="false">
                                <span>
                                    <i class="ti ti-layout-dashboard"></i>
                                </span>
                                <span class="hide-menu">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">UI COMPONENTS</span>
            </li>

            <nav class="sidebar">
              <ul>
                  <li class="sidebar-item">
                      <a class="sidebar-link" href="../src/html/ui-card.php">
                          <span>
                              <i class="ti ti-cards"></i>
                          </span>
                          <span class="hide-menu">Users</span>
                      </a>
                  </li>
                  <!-- Ajoutez d'autres éléments de la barre de navigation si nécessaire -->
              </ul>
          </nav>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="javascript:void(0)" id="events-dropdown" aria-expanded="false">
                                <span>
                                    <i class="ti ti-article"></i>

                                </span>
                                <span class="hide-menu">Evénements</span>
                                <span class="arrow"><i class="right-arrow"></i></span>
                            </a>

                            <ul class="list-unstyled" id="events-submenu">
                                <li>
                                    <i class="ti ti-calendar"></i>
                                    <a href="calendrier.php">Calendrier</a>
                                </li>
                            </ul>
                        </li>

                        <li class="sidebar-item">
              <a class="sidebar-link" href="./ui-alerts.html" aria-expanded="false">
                <span>
                  <i class="ti ti-alert-circle"></i>
                </span>
                <span class="hide-menu">Alerts</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./ui-forms.html" aria-expanded="false">
                <span>
                  <i class="ti ti-file-description"></i>
                </span>
                <span class="hide-menu">Forms</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link" href="./ui-typography.html" aria-expanded="false">
                <span>
                  <i class="ti ti-typography"></i>
                </span>
                <span class="hide-menu">Typography</span>
              </a>
            </li>
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">AUTH</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="../src/html/authentication-login.html" aria-expanded="false">
                <span>
                  <i class="ti ti-login"></i>
                </span>
                <span class="hide-menu">Deconnexion</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="../src/html/goto-front.php" aria-expanded="false">
                <span>
                  <i class="ti ti-aperture"></i>
                </span>
                <span class="hide-menu">Front Office</span>
              </a>
            </li>

            </ul>
          <div class="unlimited-access hide-menu bg-light-primary position-relative mb-7 mt-5 rounded">
            <div class="d-flex">
              <div class="unlimited-access-title me-3">
                
              </div>
              <div class="unlimited-access-img">
              
              </div>
            </div>
          </div>


                    
                </nav>
                
                <!-- End Sidebar navigation -->

                <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <!--  Sidebar End -->
        <!--  Main wrapper -->
        <div class="body-wrapper">
            <!--  Header Start -->
            
            <header class="app-header">
                <nav class="navbar navbar-expand-lg navbar-light">
                   

                    <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
                        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                            <a href="../addEvent.php" target="_blank" class="btn btn-primary">+ Ajouter événement</a>
                        </ul>
                        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                            <a href="../addSponsor.php" class="btn btn-success">+ Ajouter sponsor</a>
                        </ul>
                        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                            <a href="../listParticipants.php" class="btn btn-success">liste Participants</a>
                        </ul>
                        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                            <!-- Ajouter le bouton pour afficher les statistiques -->
                            <button id="statistique-btn" class="btn btn-info">Statistique</button> 
                        </ul>
                         <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end"> 
                        <button id="imprimer-btn" class="btn btn-success">Imprimer</button>
                         </ul>
                         <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end"> 
                            <form method="post">
        <button type="submit" name="export_pdf" class="btn btn-primary">Exporter PDF</button>
    </form>
                          </ul>

                        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                       
<a target="_blank" class="btn btn-primary"><?php echo $nom . ' ' . $prenom; ?></a>
             
             <li class="nav-item dropdown">
               <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                 aria-expanded="false">
                 <img src="../assets/images/profile/user-1.jpg" alt="" width="35" height="35" class="rounded-circle">
               </a>

       

               <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                 <div class="message-body">
                   <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                     <i class="ti ti-user fs-6"></i>
                     <p class="mb-0 fs-3">My Profile</p>
                   </a>

                   


                   <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                     <i class="ti ti-mail fs-6"></i>
                     <p class="mb-0 fs-3">My Account</p>
                   </a>
                   <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                     <i class="ti ti-list-check fs-6"></i>
                     <p class="mb-0 fs-3">My Task</p>
                   </a>
                   <a href="./authentication-login.html" class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
                 </div>
               </div>
             </li>
           </ul>
         </div>
       </nav>
      
       
     </header>
                             
            <!--  Header End -->
            <div class="container-fluid">
              <!--  Section pour afficher les détails statistiques -->
    <div id="statistiques-details" style="display: none;">
        <div style="max-width: 600px; margin: 0 auto;">
            <canvas id="statistiques-sponsors" width="400" height="400"></canvas>
        </div>
        <br>
       <center> <h3> <FONT COLOR="d63384" >Détails statistiques par ville </FONT></h3></center>
    </div>       
                <br>
                <br>
                <br>
                <center><h5 class="card-title fw-semibold mb-4">liste des événements </h5></center>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-nowrap mb-0 align-middle">
                        <thead class="text-dark fs-4">
                            <tr>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Id</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Nom</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Image</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Description</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Prix</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Date</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Nombre de places</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Durée</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Heure</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Lieu</h6>
                                </th>

                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Action</h6>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach (array_reverse($listeEvenements) as $evenement) : ?>
    <?php
    // Obtenir la date actuelle
    $dateActuelle = date("Y-m-d");

    // Comparer la date de l'événement avec la date actuelle
    $dateEvenement = $evenement->getDateEv();
    $dateDepassee = ($dateEvenement < $dateActuelle);

    // Si la date de l'événement est dépassée, ajouter une classe pour colorer la ligne en rouge
    $classeCouleur = $dateDepassee ? "text-danger" : "";
    // Ajouter une classe pour colorer la ligne en rouge si le nombre de places est égal à zéro
    $classeCouleur = ($evenement->getNombreDePlacesEv() == 0) ? "text-danger" : $classeCouleur;
    ?>

    <tr class="<?php echo $classeCouleur; ?>">
        <td class="<?php echo $classeCouleur; ?>"><?php echo $evenement->getIdEv() ?></td>
        <td class="<?php echo $classeCouleur; ?>"><?php echo $evenement->getNomEv() ?></td>
        <td class="<?php echo $classeCouleur; ?>"><img src="../<?php echo $evenement->getImageEv(); ?>" alt="Event Image" width="100"></td>
        <td class="<?php echo $classeCouleur; ?>"><?php echo $evenement->getDescriptionEv() ?></td>
        <td class="<?php echo $classeCouleur; ?>"><?php echo $evenement->getPrixEv() ?></td>
        <td class="<?php echo $classeCouleur; ?>"><?php echo $evenement->getDateEv() ?></td>
        <td class="<?php echo $classeCouleur; ?>"><?php echo $evenement->getNombreDePlacesEv() ?></td>
        <td class="<?php echo $classeCouleur; ?>"><?php echo $evenement->getDureeEv() ?></td>
        <td class="<?php echo $classeCouleur; ?>"><?php echo $evenement->getHeureEv() ?></td>
        <td class="<?php echo $classeCouleur; ?>"><?php echo $evenement->getLieuEv() ?></td>

        <td>
            <a href="../deleteEvent.php?idEv=<?php echo $evenement->getIdEv(); ?>" class="btn btn-danger">Supprimer</a>
            <a href="../updateEvent.php?idEv=<?php echo $evenement->getIdEv(); ?>" class="btn btn-primary">Modifier</a>
        </td>
    </tr>
<?php endforeach; ?>

                           
                            </tbody>
                        </table>
                    </div>
                </div>

                                 
            <!-- Section pour afficher les sponsors -->
            <div class="container mt-5">
                 <!-- Formulaire de recherche des sponsors -->
            <div class="row mb-4">
                        <div class="col">
                            <form method="post" action="backofficeEv.php">
                                <div class="input-group">
                                    <input type="text" id="searchId" name="searchId" class="form-control" placeholder="ID du Sponsor">
                                    <button type="submit" name="searchSubmit" class="btn btn-primary">Rechercher</button>
                                </div>
                            </form>
                        </div>
                    </div>

                <center><h5 class="card-title fw-semibold mb-4">Liste des sponsors </h5> </center>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-nowrap mb-0 align-middle">
                        <!-- Header du tableau des sponsors -->
                        <thead class="text-dark fs-4">
                            <tr>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Id</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Nom</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Image</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Montant</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Contact</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Adresse</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Action</h6>
                                </th>
                            </tr>
                        </thead>
                        <!-- Corps du tableau des sponsors -->
                        <tbody>
                                <?php 
                                    // Afficher tous les sponsors si aucune recherche n'a été effectuée
                                    if(empty($searchedSponsor)){
                                        foreach ($listeSponsors as $sponsor) {
                                            echo "<tr>";
                                            echo "<td>{$sponsor->getIdSp()}</td>";
                                            echo "<td>{$sponsor->getNomSp()}</td>";
                                            echo "<td><img src=\"../{$sponsor->getImageSp()}\" alt=\"Sponsor Image\" width=\"100\"></td>";
                                            echo "<td>{$sponsor->getMontantSp()}</td>";
                                            echo "<td>{$sponsor->getContactSp()}</td>";
                                            echo "<td>{$sponsor->getAdresseSp()}</td>";
                                            echo "<td>";
                                            echo "<a href=\"../deleteSponsor.php?idSp={$sponsor->getIdSp()}\" class=\"btn btn-danger\">Supprimer</a>";
                                            echo "<a href=\"../updateSponsor.php?idSp={$sponsor->getIdSp()}\" class=\"btn btn-primary\">Modifier</a>";
                                            echo "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        // Afficher les sponsors correspondants à la recherche si elle a été effectuée
                                        if($searchedSponsor) {
                                            echo "<tr>";
                                            echo "<td>{$searchedSponsor['idSp']}</td>";
                                            echo "<td>{$searchedSponsor['nomSp']}</td>";
                                            echo "<td><img src=\"../{$searchedSponsor['imageSp']}\" alt=\"Sponsor Image\" width=\"100\"></td>";
                                            echo "<td>{$searchedSponsor['montantSp']}</td>";
                                            echo "<td>{$searchedSponsor['contactSp']}</td>";
                                            echo "<td>{$searchedSponsor['adresseSp']}</td>";
                                            echo "<td>";
                                            echo "<a href=\"../deleteSponsor.php?idSp={$searchedSponsor['idSp']}\" class=\"btn btn-danger\">Supprimer</a>";
                                            echo "<a href=\"../updateSponsor.php?idSp={$searchedSponsor['idSp']}\" class=\"btn btn-primary\">Modifier</a>";
                                            echo "</td>";
                                            echo "</tr>";
                                        } else {
                                            echo "<tr><td colspan=\"7\"><div class=\"alert alert-warning\" role=\"alert\">Cet identifiant n'existe pas.</div></td></tr>";
                                        }
                                    }
                                ?>
                            </tbody>
                      
                    </table>
                </div>
            </div>
           
            <script>
        document.addEventListener('DOMContentLoaded', function() {
            var imprimerBtn = document.getElementById('imprimer-btn');

            imprimerBtn.addEventListener('click', function() {
                // Lancer l'impression
                window.print();
            });
        });
    </script>

<div class="text-end mt-3 position-relative">
    <!-- Remplacez le texte du bouton par une icône de flèche -->
    <button id="next-button" class="btn btn-primary"><i class="fas fa-arrow-right"></i></button>
    <ul id="next-options" style="display: none;" class="list-unstyled">
        <li><a href="../addEvent.php">Ajouter un événement</a></li>
        <li><a href="../addSponsor.php">Ajouter un sponsor</a></li>
    </ul>
</div>

    <!-- Script pour gérer l'affichage des options suivantes -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var nextButton = document.getElementById('next-button');
            var nextOptions = document.getElementById('next-options');

            nextButton.addEventListener('click', function() {
                if (nextOptions.style.display === 'none') {
                    nextOptions.style.display = 'block';
                    nextOptions.style.position = 'absolute';
                    nextOptions.style.top = nextButton.offsetHeight + 'px';
                } else {
                    nextOptions.style.display = 'none';
                }
            });
        });
    </script>

        </div>
    </div>

</body>

</html>
