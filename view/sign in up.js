
function validerNom() {
    var nom = document.getElementById("nom").value;
    //var msg = document.getElementById("msgNom");
    var pattern = /^[a-zA-Z]+$/;
  
    if (nom.match(pattern)) {
      msg.innerHTML = "Correct";
      msg.style.color = "green";
   /* } else {
      //msg.innerHTML = "Veuillez entrer un nom valide (lettres uniquement)";
      msg.style.color = "red";
    }*/
  }}

