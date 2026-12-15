<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des sponsors</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <style>
        /* Style pour les éléments de la liste des sponsors */
        .sponsor {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            margin-bottom: 20px;
            height: 300px; /* Hauteur fixe pour toutes les cartes */
        }

        .sponsor img {
            width: 100%;
            height: 70%; /* Ajuste la taille de l'image pour remplir complètement le conteneur */
            object-fit: cover; /* Garantit que l'image est toujours couverte */
        }

        .sponsor:hover img {
            transform: scale(1.05);
        }

        .sponsor .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }

        .sponsor:hover .overlay {
            opacity: 1;
        }

        .sponsor .overlay-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: #fff;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }

        .sponsor:hover .overlay-content {
            opacity: 1;
        }

        .sponsor-info {
            text-align: center;
            color: #fff;
        }

        .sponsor-info h4 {
            font-size: 24px;
            margin-top: 0;
            margin-bottom: 10px;
        }

        .sponsor-info p {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .custom-btn {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
            display: inline-block;
        }

       
        .title {
    text-align: center;
    font-size: 36px;
    margin-top: 20px;
    margin-bottom: 10px;
    color: #fff;
    background-color: #8B0000; /* Rouge bordeaux */
    padding: 5px 10px;
    border-radius: 20px;
    font-family: 'Arial', sans-serif;
    width: 400px; /* Largeur fixe de l'arrière-plan */
    margin-left: auto; /* Centrer horizontalement */
    margin-right: auto; /* Centrer horizontalement */
}




    </style>
</head>
<body>
    <div class="container">
        <!-- Phrase "NOS SPONSORS" -->
        <h1 class="title">NOS SPONSORS</h1>
         <br>
         
        <div class="row">
            <div class="col-lg-12">
                <div class="owl-carousel owl-theme">
                    <?php
                    // Inclure le fichier SponsorsC.php
                    require_once __DIR__ . '/../controller/SponsorsC.php';
                    // Créer une instance de la classe SponsorsC
                    $sponsorsC = new SponsorsC();
                    // Récupérer la liste des sponsors
                    $listeSponsors = $sponsorsC->listSponsors();
                    // Parcourir la liste des sponsors et afficher chaque sponsor
                    foreach ($listeSponsors as $sponsor) {
                        ?>
                        <div class="item">
                            <div class="sponsor">
                                <img src="<?php echo $sponsor->getImageSp(); ?>" class="img-fluid" alt="Image sponsor">
                                <div class="overlay">
                                    <div class="overlay-content">
                                        <div class="sponsor-info">
                                            <h4><?php echo $sponsor->getNomSp(); ?></h4>
                                            <p><?php echo $sponsor->getContactSp(); ?></p>
                                            <p><?php echo $sponsor->getAdresseSp(); ?></p>
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script>
        $(document).ready(function(){
            $('.owl-carousel').owlCarousel({
                loop:true,
                margin:10,
                nav:true,
                autoplay:true,
                autoplayTimeout:800,
                autoplayHoverPause:true,
                responsive:{
                    0:{
                        items:1
                    },
                    600:{
                        items:3
                    },
                    1000:{
                        items:5
                    }
                }
            });
        });
    </script>
</body>
</html>
