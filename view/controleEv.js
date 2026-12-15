function validateForm() {
    var nom = document.getElementById("nom").value;
    var description = document.getElementById("description").value;
    var prix = document.getElementById("prix").value;
    var date = document.getElementById("date").value;
    var duree = document.getElementById("duree").value;
    var heure = document.getElementById("heure").value;
    var places = document.getElementById("nombreDePlaces").value;
    var lieu = document.querySelector('input[name="lieu"]:checked');
    var imageEv = document.getElementById("imageEv").value;
    var isValid = true;

    // Vérification de la longueur du nom
    if (nom.length > 15) { 
        document.getElementById("erreurNom").textContent = "Le nom ne doit pas dépasser 15 caractères.";
        isValid = false;
    } else {
        document.getElementById("erreurNom").textContent = ""; 
    }

    // Vérification de la longueur de la description
    if (description.length > 60) {
        document.getElementById("erreurDescription").textContent = "La description ne doit pas dépasser 60 caractères.";
        isValid = false;
    } else {
        document.getElementById("erreurDescription").textContent = "";
    }

    // Vérification du format et de la longueur du prix
    if (prix.length > 5 || isNaN(parseFloat(prix))) {
        document.getElementById("erreurPrix").textContent = "Le prix doit ne doit pas dépasser 5 caractères.";
        isValid = false;
    } else {
        document.getElementById("erreurPrix").textContent = "";
    }
    
    // Vérification de la date
    if (date.substring(0, 4) !== "2024") {
        document.getElementById("erreurDate").textContent = "La date doit être pour l'année 2024.";
        isValid = false;
    } else {
        document.getElementById("erreurDate").textContent = "";
    }

    // Vérification de la durée
    if (duree.length !== 1 || isNaN(duree)) {
        document.getElementById("erreurDuree").textContent = "La durée doit être un seul chiffre.";
        isValid = false;
    } else {
        document.getElementById("erreurDuree").textContent = "";
    }

    // Vérification de la présence de tous les champs
    if (nom === "" || description === "" || prix === "" || date === "" || duree === "" || heure === "" || places === "" || !lieu) {
        document.getElementById("erreurChamps").textContent = "Veuillez remplir tous les champs du formulaire.";
        isValid = false;
    } else {
        document.getElementById("erreurChamps").textContent = "";
    }

    // Vérification de la présence et du type de l'image
    if (imageEv === "") {
        document.getElementById("erreurImageEv").textContent = "Veuillez sélectionner une image.";
        isValid = false;
    } else {
        var allowedExtensions = /(\.png|\.jpeg|\.jpg)$/i;
        if (!allowedExtensions.exec(imageEv)) {
            document.getElementById("erreurImageEv").textContent = "L'image doit être de type PNG ou JPEG.";
            isValid = false;
        } else {
            document.getElementById("erreurImageEv").textContent = "";
        }
    }

    return isValid;
}
