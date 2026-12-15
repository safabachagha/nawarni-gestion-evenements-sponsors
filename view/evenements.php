<?php session_start();

// Vérification si l'utilisateur est connecté
if(isset($_SESSION['user'])) {
    // Récupération du nom et du prénom de l'utilisateur à partir de la session
    $user = $_SESSION['user'];
    $nom = $user['nom'];
    $prenom = $user['prenom'];
    $cin = $user['cin'];
    $email = $user['email'];
    $mdp = $user['mdp'];
    $telephone=$user['telephone'];

    // Affichage du nom et du prénom de l'utilisateur
   // echo "Bonjour $prenom $nom";
} else {
 if (!isset($_SESSION['user']) || $_SESSION['user'] === null) {
    // Redirection vers la page de connexion si l'utilisateur n'est pas connecté
    header('Location:login.php');
    exit;
}}
?>


<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="Template Mo">
  <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900" rel="stylesheet">
   
  <title>NAWAR-NI</title>
  <link rel="shortcut icon" type="image/png" href="assets/images/logos/dark-logo.png" />
  <!-- Bootstrap core CSS -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">


  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="assets/css/fontawesome.css">
  <link rel="stylesheet" href="assets/css/templatemo-edu-meeting.css">
  <link rel="stylesheet" href="assets/css/owl.css">
  <link rel="stylesheet" href="assets/css/lightbox.css">
  <!--
  
TemplateMo 569 Edu Meeting

https://templatemo.com/tm-569-edu-meeting

-->
</head>



<body>

  <!-- Sub Header -->
  <div class="user-profile">
    <img src="../view/assets/images/profile.png" alt="Avatar" class="avatar">
    <p><b><?php echo $prenom . ' ' . $nom; ?></b></p>

</div>
  
  <style>
/* Style pour l'image ronde */
.avatar {
    width: 50px; /* Modifier la taille de l'image selon vos besoins */
    height: 40px; /* Modifier la taille de l'image selon vos besoins */
    border-radius: 50%; /* Pour obtenir une forme ronde */
    margin-right: 10px; /* Espacement entre l'image et le texte */
}

/* Style pour le nom de compte utilisateur */
/* Style pour le nom de compte utilisateur */
.user-profile p {
    display: inline; /* Pour que le texte apparaisse à côté de l'image */
    font-size: 18px; /* Taille de la police */
    text-transform: uppercase; /* Convertit le texte en majuscules */
}

</style>
  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <nav class="main-nav">
            <!-- ***** Logo Start ***** -->
            <a href="index.html" class="logo">
              NAWAR-NI
            </a>
            <!-- ***** Logo End ***** -->
            <!-- ***** Menu Start ***** -->
            <ul class="nav">
              <li><a href="font.php">Home</a></li>
              <li><a href="evenements.html" class="active">evénements</a></li>
              <li><a href="index.html">Apply Now</a></li>
              <li class="has-sub">
                <a href="javascript:void(0)">Pages</a>
                <ul class="sub-menu">
                  <li><a href="meetings.html">Upcoming Meetings</a></li>
                  <li><a href="meeting-details.html">Meeting Details</a></li>
                </ul>
              </li>
              <li><a href="index.html">Courses</a></li>
              <li class="has-sub">
                <a href=""id="logout">log out</a>
                <ul class="sub-menu">
                  <li><a href="../view/font2.php">update profile</a></li>
                  <li><a href="../view/log out.php" id="logout">Déconnexion</a></li>
            </ul>
            <a class='menu-trigger'>
              <span>Menu</span>
            </a>
            <!-- ***** Menu End ***** -->
          </nav>
        </div>
      </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->

  <section class="heading-page header-text" id="top">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <h6>NAWAR-NI vous propose une diversité d'événements</h6>
          <h2>"Rejoignez l'expérience : Vivez des moments uniques avec nous !"</h2>
        </div>
      </div>
    </div>
  </section>

  <section class="meetings-page" id="meetings">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="row">
            <div class="col-lg-12">
              <div class="filters">
                <ul>
                  <li data-filter="*" class="active">Tous les événements</li>
                  <li data-filter=".soon">Bientôt</li>
                  <li data-filter=".imp">Important</li>
                  <li data-filter=".att">Attractive</li>
                </ul>
              </div>
            </div>
            
            <!-- Afficher les événements -->
            <?php
              // Inclure le fichier listEvent.php
              include 'listEvent.php';

             
            ?>
             
            
          </div>
        </div>
      </div>
      <p>Contenu de votre page.</p>
    <hr> <!-- Ligne horizontale -->
    </div>
      
    <div class="footer">
    <?php
              // Inclure le fichier listEvent.php
              include 'listSponsor.php';

             
            ?>
    </div>
  </section>
     



  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <script src="assets/js/isotope.min.js"></script>
  <script src="assets/js/owl-carousel.js"></script>
  <script src="assets/js/lightbox.js"></script>
  <script src="assets/js/tabs.js"></script>
  <script src="assets/js/isotope.js"></script>
  <script src="assets/js/video.js"></script>
  <script src="assets/js/slick-slider.js"></script>
  <script src="assets/js/custom.js"></script>
  <script>
    //according to loftblog tut
    $('.nav li:first').addClass('active');

    var showSection = function showSection(section, isAnimate) {
      var
        direction = section.replace(/#/, ''),
        reqSection = $('.section').filter('[data-section="' + direction + '"]'),
        reqSectionPos = reqSection.offset().top - 0;

      if (isAnimate) {
        $('body, html').animate({
          scrollTop: reqSectionPos
        },
          800);
      } else {
        $('body, html').scrollTop(reqSectionPos);
      }

    };

    var checkSection = function checkSection() {
      $('.section').each(function () {
        var
          $this = $(this),
          topEdge = $this.offset().top - 80,
          bottomEdge = topEdge + $this.height(),
          wScroll = $(window).scrollTop();
        if (topEdge < wScroll && bottomEdge > wScroll) {
          var
            currentId = $this.data('section'),
            reqLink = $('a').filter('[href*=\\#' + currentId + ']');
          reqLink.closest('li').addClass('active').
            siblings().removeClass('active');
        }
      });
    };

    $('.main-menu, .responsive-menu, .scroll-to-section').on('click', 'a', function (e) {
      e.preventDefault();
      showSection($(this).attr('href'), true);
    });

    $(window).scroll(function () {
      checkSection();
    });
  </script>
</body>

</html>
