
<!DOCTYPE html>
<html>
    <head>
        <title>login form</title>
        <link rel="stylesheet" type="text/css" href="sign in up.css">
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">
        <link rel="shortcut icon" type="image/png" href="..\view\src\assets\images\logos\logo2site.png" />
        



    </head>

    <body>
        <div id="success-message-container"></div>
       
        <div class="container" id="main">
            
                
            <div class="sign-up">
                <form method="POST" action="../view/adduser.php" onsubmit="return validateAndSignUp()">
                    <h1>Create Account</h1>
                    
                    <div class="social-container">
                    <a href="https://www.facebook.com/" class="social"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.google.tn" class="social"><i class="fab fa-google-plus-g"></i></a>
                    <a href="https://www.linkedin.com" class="social"><i class="fab fa-linkedin-in"></i></a>
                    
                </div>
                
                <input type="text" name="nom" id="nom" placeholder="Nom" > 
                <label id="nomerror"></label>
                <input type="text" name="prenom" id="prenom" placeholder="Prenom" >
                <label id="prenomerror"></label>
                <input type="text" name="cin" id="cin" placeholder="Cin" >
                <label id="cinerror"></label>
           
                <input type="email" name="email" id="email" placeholder="Email" >
                <label id="emailerror"></label>
                <input type="tel" name="telephone" id="telephone" placeholder="Telephone" >
                <label id="telerror"></label>
                <div class="password-container">
    <input type="password" name="mdp" id="mdp" placeholder="Mot de passe">
    <a  id="password-toggle" onclick="togglePasswordVisibility1()">Afficher/Masquer</a>
</div>
<label id="mdperror"></label>
             
                
                <style>
                    .radio-container {
                        display: flex;
                    }
                
                    .radio-container label {
                        margin-right: 10px;
                        font-size: 16px; /* Modifier la taille de la police */
                        font-family: Arial, sans-serif; /* Modifier la famille de police */
                        color: #333; /* Changer la couleur de la police */
                    }

                    #nomerror,#prenomerror ,#emailerror,#cinerror,#niveauerror,#mdperror,#PASSWORDerror,#emailerror1,#telerror{
        color: red;
        font-size: 11px;
    }
    #mdp {
        width: 280px; /* Largeur spécifique pour l'input */
    }
    #password {
        width: 280px; /* Largeur spécifique pour l'input */
    }
    .password-container {
        position: relative;
        display: inline-block;
    }
    #password-toggle {
        font-size: 12px; /* Taille de police plus petite */
        position: absolute;
        right: 20px; /* Décalage à droite */
        top: 20%; /* Centre verticalement */
        transform: translateY(-40%); /* Correction pour centrer verticalement */
    }
                </style>
                
                <div class="radio-container">
            <label><input type="radio" id="etudiant" name="fonctionalite" value="Etudiant" required="" onchange="toggleNiveau()"> Etudiant</label>
            <label><input type="radio" id="professeur" name="fonctionalite" value="Professeur" required="" onchange="toggleNiveau()"> Professeur</label>
            <label><input type="radio" id="administrateur" name="fonctionalite" value="Administrateur" required="" onchange="toggleNiveau()"> Administrateur</label>
        </div>
        
        <div id="niveau-container" style="display: none;">
            <input type="text" name="niveau" id="niveau" placeholder="Taper votre niveau : Etudiant:1 ou 2" >
            <label id="niveauerror"></label>
        </div>
        
                  
                <button >Sign Up</button>
                </form>
                
            </div>
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Login Form</title>
            </head>
            <body>
                <div class="sign-in">


                    <form action="../view/login.php" method="POST" onsubmit="return validateAndSignIN()">
                        <h1>Sign in</h1>
                        <input type="email" id="email1" name="email" placeholder="Email" >
                        <label id="emailerror1"></label>
                        <div class="password-container">
    <input type="password" name="password" id="password" placeholder="Mot de passe">
    <a  id="password-toggle" onclick="togglePasswordVisibility()">Afficher/Masquer</a>
</div>
<label id="PASSWORDerror"></label>

                        <a href="../view/confirmerpersonne.html" style="text-decoration: none; color: #333;">Forgot Password?</a>
                        <button type="submit">Sign in</button>
                    </form>
                </div>
            </body>
       
            

            <div class="overlay-container">
                <div class="overlay">
                    <div class="overlay-left">
                        <h1>Welcome Back!</h1>
                        <p>To keep connected with us please login with your personal info</p>
                        <button id="signIN">Sign In</button>
                    </div>
                    <div class="overlay-right">
                        <img src="..\view\src\assets\images\logos\logo2site.png" width="120" alt="logo" height="100" align="left"/>
                        <h1>Hello,Friend</h1>
                        
                        <p>Enter your personnel details and start journey with us</p>
                        <button type="submit" id="signUP" >Sign Up</button>
                    </div> 



                </div>
            </div>
        </div>
        <script type="text/javascript">
            const signUpButton=document.getElementById('signUP');
            const signInButton=document.getElementById('signIN');
            const main=document.getElementById('main');

            signUpButton.addEventListener('click',()=>{
                main.classList.add("right-panel-active");
            });
            signInButton.addEventListener('click',()=>{
                main.classList.remove("right-panel-active");
            });


            function toggleNiveau() {
            const etudiantChecked = document.getElementById('etudiant').checked;
            const niveauContainer = document.getElementById('niveau-container');
            
            if (etudiantChecked) {
                niveauContainer.style.display = 'block';
            } else {
                niveauContainer.style.display = 'none';
            }
        }
           
    function togglePasswordVisibility() {
        var passwordField = document.getElementById("password");
        if (passwordField.type === "password") {
            passwordField.type = "text";
        } else {
            passwordField.type = "password";
        }
    }

    function togglePasswordVisibility1() {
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

    function validatePhoneNumber() {
    const phoneInput = document.getElementById('telephone');
    const phoneValue = phoneInput.value.trim();
    const numbersOnly = /^\+216\d{8}$/;

    if (phoneValue.length !== 12) { // Change 8 à 11 pour inclure le préfixe "+216"
        document.getElementById('telerror').innerText = "Le numéro de téléphone doit commencer par +216 suivi de 8 chiffres.";
        return false; 
    }

    if (!phoneValue.match(numbersOnly)) {
        document.getElementById('telerror').innerText = "Le numéro de téléphone doit commencer par +216 suivi de 8 chiffres.";
        return false;
    }

    // Si toutes les validations passent, effacez le message d'erreur
    document.getElementById('telerror').innerText = ""; // Correction de l'ID utilisé ici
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
    const fonctionInput = document.querySelector('input[name="fonctionalite"]:checked');
    
    // Vérifie si l'option "Etudiant" est sélectionnée
    if (fonctionInput && fonctionInput.value === "Etudiant") {
        const niveauInput = document.getElementById('niveau');
        const niveauValue = niveauInput.value.trim();

        if (niveauValue !== '1' && niveauValue !== '2') {
            document.getElementById('niveauerror').innerText = "Le champ Niveau doit être soit :'1' ou '2' pour les étudiants.";
            return false; 
        }

        document.getElementById('niveauerror').innerText = "";
        return true;
    }

    // Si une autre fonctionnalité est sélectionnée, la validation du niveau n'est pas nécessaire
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


function validatePassword1() {
    const passwordInput = document.getElementById('password');
    const passwordValue = passwordInput.value.trim();
    const uppercaseLetters = /[A-Z]/;
    const lowercaseLetters = /[a-z]/;
    const numbers = /[0-9]/;

    if (!uppercaseLetters.test(passwordValue) || !lowercaseLetters.test(passwordValue) || !numbers.test(passwordValue)) {
        document.getElementById('PASSWORDerror').innerText = "Le mot de passe doit contenir au moins une lettre majuscule, une lettre minuscule et un chiffre.";
        return false; 
    }

   
    document.getElementById('PASSWORDerror').innerText = "";
    return true;
}


function validateEmail1() {
    const emailInput = document.getElementById('email1');
    const emailValue = emailInput.value.trim();
    const emailFormat = /\S+@\S+\.\S+/;

    if (!emailValue || !emailValue.match(emailFormat)) {
        document.getElementById('emailerror1').innerText = "Veuillez entrer une adresse email valide.";
        return false;
    }
    document.getElementById('emailerror1').innerText = "";
    return true;
}


function validateAndSignUp() {
    const nomValid = validatenom();
    const prenomValid = validateprenom();
    const cinValid = validateCIN();
    const niveauValid = validateNiveau();
    const emailValid = validateEmail();
    const passwordValid = validatePassword();
    //const fonctionvalid = validateFonctionalite();
    const telvalid = validatePhoneNumber();

    // Vérifie si toutes les validations sont valides
    if (nomValid && prenomValid && cinValid && niveauValid && emailValid && passwordValid && telvalid ) {
       alert("Bienvenue  \nVotre inscription sur notre site éducatif 'Nawar-nii' a été effectuée avec succès.")
        return true; 
    } else {
        
        return false;
    }
}


function validateAndSignIN() {
   
    const emailValid = validateEmail1();
    const passwordValid = validatePassword1();
   

    // Vérifie si toutes les validations sont valides
    if ( emailValid && passwordValid1 ) {
       
        return true; 
    } else {
        
        return false;
    }
}

            
        </script>


    </body>
</html>