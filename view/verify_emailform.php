<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email de compte</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">

</head>
<body>
    <div class="container">
    <h2>Validation d'email</h2>


    <?php if(isset($_GET['error_message'])): ?>
        <p class="error-message"><?php echo htmlspecialchars($_GET['error_message']); ?></p>
        <?php endif; ?>



    <form action="verify_email.php" method="POST"  onsubmit="return validateemailandphone()">
        <label for="phone">Entrer l'email de votre compte</label><br>
        <input type="email" id="email" name="email" required><br><br>
        <label id="emailerror"></label><br><br>
        
            <label for="phone">Enter your phone number:</label><br>
            <input type="text" id="telephone" name="telephone" ><br><br>
            <label id="phoneerror"></label><br><br>
            <button type="submit">Send Code</button>
        </form>
    
    </div>
    <style>
        /* Styles personnalisés */
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f0f0f0; /* Couleur de fond de la page */
            display: flex; /* Utilisation de Flexbox */
            align-items: center; /* Centrer verticalement */
            justify-content: center; /* Centrer horizontalement */
            height: 100vh; /* Hauteur de l'écran */
        }
        .container {
            max-width: 400px; /* Largeur maximale du contenu */
            padding: 20px;
            border-radius: 10px; /* Bordures arrondies */
            background-color: #fff; /* Couleur de fond du formulaire */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); /* Ombre légère */
        }
        h3 {
            color: #333;
            text-align: center;
        }
        p {
            color: #666;
            text-align: center;
        }
        form {
            margin-top: 20px;
        }
        label {
            font-weight: bold;
        }
        input[type="text"] {
            width: calc(100% - 22px); /* Largeur du champ de texte */
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            width: 100%;
            background-color: #007bff;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        #emailerror,#phoneerror,.error-message {
            color: red;
        }{
        color: red;
        font-size: 11px;
    }
       
        </style>
        <script>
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

function validatePhoneNumber() {
    const phoneInput = document.getElementById('telephone');
    const phoneValue = phoneInput.value.trim();
    const phonePattern = /^\+216\d{8}$/; // Expression régulière pour vérifier le numéro de téléphone

    if (!phonePattern.test(phoneValue)) {
        document.getElementById('phoneerror').innerText = "Le numéro de téléphone doit commencer par +216 suivi de 8 chiffres.";
        return false;
    }

    // Si toutes les validations passent, effacez le message d'erreur
    document.getElementById('phoneerror').innerText = "";
    return true;
}


function validateemailandphone() {
   
   const emailValid = validateEmail();
   const phoneValid = validatePhoneNumber();
  

   // Vérifie si toutes les validations sont valides
   if ( emailValid && phoneValid ) {
      
       return true; 
   } else {
       
       return false;
   }
}


</script>
</body>
</html>
