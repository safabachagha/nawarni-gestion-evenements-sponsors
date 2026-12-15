<?php

include '../../../controller/userC.php';
require_once "../../../models/user.php";

session_start();

// Vérification si l'utilisateur est connecté
if(isset($_SESSION['user1'])) {
    // Récupération du nom et du prénom de l'utilisateur à partir de la session
    $user1 = $_SESSION['user1'];
    $nom = $user1['nom'];
    $prenom = $user1['prenom'];
    $telephone=$user1['telephone'];

    // Affichage du nom et du prénom de l'utilisateur
   // echo "Bonjour $prenom $nom";
} else {
  if (!isset($_SESSION['user1']) || $_SESSION['user1'] === null) {
    // Rediriger vers la page de connexion
    header('Location: loginback.php');
    exit;
}
}


$userC = new userC();

$result = $userC->getuser($_GET['id']);


if (isset($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['niveau'], $_POST['fonctionalite'], $_POST['mdp'])) {
    if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['email'])) {
        
        $user = new User( $_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['mdp'], $_POST['niveau'], $_POST['fonctionalite'],$_POST['cin'],$result['telephone'] ,null);

        $userC->updateuser($_GET['id'],$user);

        header('Location: ui-card.php');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update user</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="shortcut icon" type="image/png" href="..\view\src\assets\images\logos\logo2site.png" />
  
    <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
            <a target="_blank" class="btn btn-primary"><?php echo $nom . ' ' . $prenom; ?></a>
            <li class="nav-item dropdown">
                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <img src="../assets/images/profile/user-1.jpg" alt="" width="35" height="35"
                        class="rounded-circle">
                </a>
            </li>
        </ul>
    </div>
    <style>

.navbar-collapse {
            margin-bottom: 20px; /* Ajoutez une marge en bas */
        }

        .nav-link.nav-icon-hover img {
            margin-right: 10px; /* Ajoute un espace à droite de l'image */
            padding: 5px; /* Ajoute un padding autour de l'image */
            background-color: #f8f9fa; /* Ajoute une couleur de fond au padding */
            border-radius: 50%; /* Rend l'image ronde */
        }
.wrapper {
    width: 80%;
    max-width: 400px;
    margin: 20px auto;
    padding: 20px;
    background-color: #f9f9f9;
    border: 1px solid #ccc;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.wrapper h1 {
    font-size: 24px;
    text-align: center;
    margin-bottom: 20px;
    color: #333; /* Couleur du texte */
}

.wrapper input[type="text"],
.wrapper input[type="submit"] {
    width: calc(100% - 20px);
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

.wrapper input[type="submit"] {
    background-color: #007bff;
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    border: none;
    cursor: pointer;
}

.wrapper input[type="submit"]:hover {
    background-color: #0056b3;
}

/* Styles pour le formulaire */
.wrapper {
    width: 80%;
    max-width: 400px;
    margin: 20px auto;
    padding: 20px;
    background-color: #f9f9f9;
    border: 1px solid #ccc;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.wrapper h1 {
    font-size: 24px;
    text-align: center;
    margin-bottom: 20px;
    color: #333; /* Couleur du texte */
}

.input-box input[type="text"],
.input-box input[type="submit"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

.input-box input[type="submit"] {
    background-color: #007bff;
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    border: none;
    cursor: pointer;
}

.input-box input[type="submit"]:hover {
    background-color: #0056b3;
}
/* Nouveau style pour les champs de saisie et le bouton */
.input-box input[type="text"],
.input-box input[type="submit"] {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 2px solid #007bff; /* Bordure */
    border-radius: 8px;
    box-sizing: border-box;
    transition: all 0.3s ease; /* Animation de transition */
}

.input-box input[type="text"]:hover,
.input-box input[type="submit"]:hover {
    border-color: #0056b3; /* Changement de couleur de la bordure au survol */
}

.input-box input[type="submit"] {
    background-color: #007bff;
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s ease; /* Animation de transition */
}


.input-box input[type="submit"]:hover {
    background-color: #0056b3; /* Changement de couleur du bouton au survol */
}

.radio-container {
    margin-bottom: 15px;
}

.radio-container label {
    margin-right: 15px;
    color: #333;
}
/* Nouveau style pour les champs de saisie et le bouton */
.input-box input[type="text"],
.input-box input[type="submit"] {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 2px solid #007bff; /* Bordure */
    border-radius: 20px; /* Nouveau border-radius */
    box-sizing: border-box;
    transition: all 0.3s ease; /* Animation de transition */
}

.input-box input[type="text"]:hover,
.input-box input[type="submit"]:hover {
    border-color: #0056b3; /* Changement de couleur de la bordure au survol */
}

.input-box input[type="submit"] {
    background-color: #ff7f50; /* Nouvelle couleur orange */
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s ease; /* Animation de transition */
}

.input-box input[type="submit"]:hover {
    background-color: #ff6347; /* Changement de couleur du bouton au survol */
}


.input-box input {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

.input-box input::placeholder {
    color: #aaa;
}

.input-box input[type="submit"] {
    background-color: #007bff;
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    border: none;
    cursor: pointer;
}

.input-box input[type="submit"]:hover {
    background-color: #0056b3;
}

.error-message {
    color: red;
    font-size: 14px;
    margin-top: 5px;
}

#nomerror,#prenomerror ,#emailerror,#cinerror,#niveauerror,#mdperror,#PASSWORDerror,#emailerror1{
        color: red;
        font-size: 11px;
    }
</style>
</head>


<body>


    
    <form method="post" onsubmit="return validateAndModify()">
        <div class="wrapper">
            <h1>Modifier l'utilisateur</h1>
            <!-- Champs du formulaire ici -->
            <div class="input-box">
                <input type="text" id="nom" name="nom" placeholder="Nom" value="<?php echo $result['nom'] ?>">
                <label id="nomerror"></label>
                <input type="text" id="prenom" name="prenom" placeholder="Prénom" value="<?php echo $result['prenom'] ?>">
                <label id="prenomerror"></label>
                <input type="text" id="email" name="email" placeholder="Email" value="<?php echo $result['email'] ?>">
                <label id="emailerror"></label>
                <a  onclick="togglePasswordVisibility()">Afficher/Masquer</a>
                <input type="password" id="mdp" name="mdp" placeholder="Mot de passe" value="<?php echo $result['mdp'] ?>">
                <label id="mdperror"></label>
               
                <input type="text" id="niveau" name="niveau" placeholder="Niveau" value="<?php echo $result['niveau'] ?>">
                <label id="niveauerror"></label>

                 <input type="text" id="cin" name="cin" placeholder="CIN" value="<?php echo $result['cin'] ?>">
                 <label id="cinerror"></label>
                 <div class="radio-container">
                    <label><input type="radio" id="fonctionalite" name="fonctionalite" value="Etudiant" <?php if($result['fonctionalite'] === 'Etudiant') echo 'checked'; ?>> Etudiant</label>
                    <label><input type="radio" id="fonctionalite" name="fonctionalite" value="Professeur" <?php if($result['fonctionalite'] === 'Professeur') echo 'checked'; ?>> Professeur</label>
                    <label><input type="radio" id="fonctionalite" name="fonctionalite" value="Administrateur" <?php if($result['fonctionalite'] === 'Administrateur') echo 'checked'; ?>> Admin</label>
                </div>
                <input type="submit" value="OK">
            </div>
        </div>
    </form>
<?php
include __DIR__ . '../updateUser.php';
?>


<script>
     

    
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


function validateNiveau() {
    const niveauInput = document.getElementById('niveau');
    const niveauValue = niveauInput.value.trim();

  
    if (niveauValue !== '1' && niveauValue !== '2' && niveauValue !== '---') {
        document.getElementById('niveauerror').innerText = "Le champ Niveau doit être soit :\nEtudiant:'1' ou '2' Professeur '---' ou Administrateur= '---'!";
        return false; 
    }
    document.getElementById('niveauerror').innerText = "";
    return true;
}

function validateFonctionalite() {
    const fonctionInput = document.getElementById('fonctionalite');
    const fonctionValue = fonctionInput.value.trim();
  
    if ( fonctionValue!="Etudiant" && fonctionValue!="Professeur" && fonctionValue!="Administrateur") {
        alert("Nawarni: \nLe champ fonctionalite  doit etre soit: \nEtudiant\nProfesseur \nAdministrateur.");
        return false; 
    }

   
    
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




function validateAndModify() {
    const nomValid = validatenom();
    const prenomValid = validateprenom();
    const cinValid = validateCIN();
    const niveauValid = validateNiveau();
    const emailValid = validateEmail();
    const passwordValid = validatePassword();
    const fonctionvalid=validateFonctionalite();

    // Vérifie si toutes les validations sont valides
    if (nomValid && prenomValid && cinValid && niveauValid && emailValid && passwordValid && fonctionvalid) {
       alert("MODIFICATION A EFFECTUEE AVEC SUCCEES!.")
        return true; 
    } else {
        
        return false;
    }
}


            
        </script>


</body>
</html>


