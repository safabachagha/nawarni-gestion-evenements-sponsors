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
    $fonctionalite = $user['fonctionalite'];
    $niveau = $user['niveau'];
    $telephone = $user['telephone'];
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
  <meta name="author" content="TemplateMo">
  <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900" rel="stylesheet">
  <link rel="shortcut icon" type="image/png" href="..\view\src\assets\images\logos\logo2site.png" />

  <title>Nawarni</title>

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
  <div class="sub-header">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 col-sm-8">
          <div class="left-content">
            <!-- Utilisation d'une balise div pour styliser le nom de compte utilisateur avec une image ronde -->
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

#nomerror,#prenomerror ,#emailerror,#cinerror,#mdperror,#telerror{
        color: red;
        font-size: 11px;

    }

    .password-container {
        position: relative;
        
    }
    #password-toggle {
        font-size: 10px; /* Taille de police plus petite */
        color: orange;
        position: absolute;
        right: 10px; /* Décalage à droite */
        top: 30%; /* Centre verticalement */
        transform: translateY(-40%); /* Correction pour centrer verticalement */
    }
    #mdp{
      width: 380px;
    }

</style>
          </div>
        </div>
        <div class="col-lg-4 col-sm-4">
          <div class="right-icons">
            <ul>
              <li><a href="https://www.facebook.com/"><i class="fa fa-facebook"></i></a></li>
              <li><a href="https://twitter.com/i/flow/login"><i class="fa fa-twitter"></i></a></li>
              <li><a href="https://www.behance.net/gallery/44177563/connexion"><i class="fa fa-behance"></i></a></li>
              <li><a href="https://www.linkedin.com"><i class="fa fa-linkedin"></i></a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
   




           

              <a class='menu-trigger'>
                
              </a>
              <!-- ***** Menu End ***** -->
          </nav>
        </div>
      </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->


        

  
  <section class="contact-us" id="contact">
    <div class="container">
      <div class="row">
        <div class="col-lg-9 align-self-center">
          <div class="row">
            <div class="col-lg-12">
              <form id="contact" action="updateUser.php" method="post" onsubmit="return validateAndModify()">
                <div class="row">
                  <div class="col-lg-10">
                    <h2>Modifier profile</h2>
                  </div>
                  <div class="col-lg-4">
                    
                    <fieldset>
                      <input name="nom"  type="text" id="nom" placeholder="TONNOM...*" value="<?php echo $nom ?>">
                      <label id="nomerror"></label>
                    </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset>
                      <input name="email" type="emailt" id="email"  placeholder="Ton EMAIL..."value="<?php echo $email ?>">
                      <label id="emailerror"></label>
                    </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset>
                      <input name="prenom" type="text" id="prenom" placeholder="TONPRENOM...*" value="<?php echo $prenom ?>">
                      <label id="prenomerror"></label>
                     </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset>
                    <div class="password-container">
    <input type="password" name="mdp" id="mdp" placeholder="Mot de passe" value="<?php echo $mdp ?>">
    <a  id="password-toggle" onclick="togglePasswordVisibility()"><b>Afficher/Masquer</b></a>
</div>
                      <label id="mdperror"></label>
                    </fieldset>
                    
                  </div>
                  <div class="col-lg-4">
                  <fieldset>
                  <input name="cin" type="text" id="cin" placeholder="CIN...*" value="<?php echo $cin ?>">
                  <label id="cinerror"></label>
                </fieldset>
                  </div>
                  <div class="col-lg-4">
                  <fieldset>
                  <input name="telephone" type="tel" id="telephone" placeholder="TELEPHONE...*" value="<?php echo $telephone ?>">
                  <label id="telerror"></label>
                </fieldset>
                  </div>
                  <div class="col-lg-4">
                    <fieldset>

                      <button  id="form-submit" class="button">MODIFIER</button>
                    </fieldset>
                    </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        

    <div class="footer">
      <p>Nawarni </p>
        
      </p>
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


    function togglePasswordVisibility() {
        var passwordField = document.getElementById("mdp");
        if (passwordField.type === "password") {
            passwordField.type = "text";
        } else {
            passwordField.type = "password";
        }
    }



  
     

    function validatenom() {
        const nomInput = document.getElementById('nom');
        const nomValue = nomInput.value.trim();
        const lettersOnly = /^[a-zA-Z]+$/;

        if (nomValue.length < 3 || nomValue.length > 15) {
            document.getElementById('nomerror').innerText = "Le champ Nom doit avoir une longueur entre 3 et 15 caractères.";
            return false; 
        }

        if (!nomValue.match(lettersOnly)) {
            document.getElementById('nomerror').innerText = "Le champ Nom ne doit contenir que des lettres!";
            return false;
        }

        // Si toutes les validations passent, effacez le message d'erreur
        document.getElementById('nomerror').innerText = "";
        return true;
    }

function validateprenom() {
    const prenomInput = document.getElementById('prenom');
    const prenomValue = prenomInput.value.trim(); 
    const lettersOnly = /^[a-zA-Z]+$/;

   
    if (prenomValue.length < 3 || prenomValue.length > 15) {
        document.getElementById('prenomerror').innerText = " Le champ Prénom doit avoir une longueur entre 3 et 15 caractères!";
        return false; 
    }

    if (!prenomValue.match(lettersOnly)) {
        document.getElementById('prenomerror').innerText = "Le champ Prénom ne doit contenir que des lettres!";
        return false; 
    }
 // Si toutes les validations passent, effacez le message d'erreur
 document.getElementById('prenomerror').innerText = "";
        return true;

}


function validateCIN() {
    const cinInput = document.getElementById('cin');
    const cinValue = cinInput.value.trim();
    const numbersOnly = /^[0-9]+$/;

 
    if (cinValue.length !== 8) {
        document.getElementById('cinerror').innerText = "Le champ CIN doit avoir une longueur de 8 caractères!";
        return false; 
    }

   
    if (!cinValue.match(numbersOnly)) {
        document.getElementById('cinerror').innerText ="Le champ CIN ne doit contenir que des chiffres!";
        return false;
    }
    document.getElementById('cinerror').innerText = "";
    return true;
}





function validateEmail() {
    const emailInput = document.getElementById('email');
    const emailValue = emailInput.value.trim();
    const emailFormat = /\S+@\S+\.\S+/;

    if (!emailValue || !emailValue.match(emailFormat)) {
        document.getElementById('emailerror').innerText = "Veuillez entrer une adresse email valide.";
        return false;
    }
    document.getElementById('emailerror').innerText = "";
    return true;
}


function validatePassword() {
    const passwordInput = document.getElementById('mdp');
    const passwordValue = passwordInput.value.trim();
    const uppercaseLetters = /[A-Z]/;
    const lowercaseLetters = /[a-z]/;
    const numbers = /[0-9]/;

    if (!uppercaseLetters.test(passwordValue) || !lowercaseLetters.test(passwordValue) || !numbers.test(passwordValue)) {
        document.getElementById('mdperror').innerText = "Le mot de passe doit contenir au moins une lettre majuscule, une lettre minuscule et un chiffre.";
        return false; 
    }

   
    document.getElementById('mdperror').innerText = "";
    return true;
}

function validatePhoneNumber() {
    const phoneInput = document.getElementById('telephone');
    const phoneValue = phoneInput.value.trim();
    const numbersOnly = /^[0-9]+$/;

    if (phoneValue.length !== 8) {
        document.getElementById('telerror').innerText = "Le numéro de téléphone doit avoir une longueur de 8 chiffres.";
        return false; 
    }

    if (!phoneValue.match(numbersOnly)) {
        document.getElementById('telerror').innerText = "Le numéro de téléphone ne doit contenir que des chiffres!";
        return false;
    }

    // Si toutes les validations passent, effacez le message d'erreur
    document.getElementById('phoneerror').innerText = "";
    return true;
}



function validateAndModify() {
    const nomValid = validatenom();
    const prenomValid = validateprenom();
    const cinValid = validateCIN();
    const telvalid=validatePhoneNumber();
    
    const emailValid = validateEmail();
    const passwordValid = validatePassword();
    

    // Vérifie si toutes les validations sont valides
    if (nomValid && prenomValid && cinValid && emailValid && passwordValid && telvalid ) {
       alert("Modification avec succes!")
        return true; 
    } else {
        
        return false;
    }
}


            
        </script>
</body>

</body>

</html>