<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../controller/EvenementC.php';

if (isset($_GET['event_id']) && isset($_GET['user_id'])) {
    $eventId = $_GET['event_id'];
    $userId = $_GET['user_id'];

    $eventcontroller = new EvenementC();

    // Récupérer les détails de l'événement
    $evenement = $eventcontroller->getEvenementById($eventId);

    if ($evenement) {
        // Créer un nouvel objet TCPDF
        require_once('tcpdf/tcpdf.php');
        $pdf = new TCPDF();

        // Définir les métadonnées du PDF
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Your Name');
        $pdf->SetTitle('Reçu d\'inscription à l\'événement');
        $pdf->SetSubject('Reçu d\'inscription à l\'événement');
        $pdf->SetKeywords('Reçu, Inscription, Événement');

        // Ajouter une page
        $pdf->AddPage();

        // Redimensionner et insérer l'image du logo
        $logoImagePath = 'assets/images/safa1.jpg'; // Chemin de votre image de logo
        $logoWidth = 20; // Largeur souhaitée du logo en pixels
        $logoHeight = 20; // Hauteur souhaitée du logo en pixels
        $pdf->Image($logoImagePath, $x = 15, $y = 15, $w = $logoWidth, $h = $logoHeight, $type = '', $link = '', $align = '', $resize = false, $dpi = 300, $palign = '', $ismask = false, $imgmask = false, $border = 0, $fitbox = false, $hidden = false, $fitonpage = false);

        // Générer le contenu HTML du reçu avec le CSS inclus
        $html = '
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Reçu d\'inscription à l\'événement</title>
            <style>
                /* Ajoutez votre CSS ici */
                body {
                    font-family: Arial, sans-serif;
                    background-color: #f2f2f2;
                    color: #333;
                    margin: 0;
                    padding: 0;
                }
                .container {
                    max-width: 600px;
                    margin: 50px auto;
                    padding: 20px;
                    background-color: #fff;
                    border-radius: 10px;
                    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
                    position: relative; /* Ajout pour positionner le logo */
                    border: 2px solid #bd3f2e; /* Ajout pour encadrer le reçu */
                }
                .logo {
                    position: absolute;
                    top: 15px;
                    left: 15px;
                }
                h1 {
                    color: #2bbea6;
                    text-align: center;
                    margin-bottom: 40px;
                }
                ul {
                    list-style-type: none;
                    padding: 0;
                }
                ul li {
                    margin-bottom: 10px;
                }
                .encouragement {
                    text-align: center;
                    font-size: 18px;
                    color:#bd3f2e;
                    margin-bottom: 20px;
                }
                .h4 {
                    text-align: center;
                    margin-bottom: 10px;
                    color:#41989e;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <h1>Bienvenue ' . $_SESSION["user"]["nom"] . ' à ' . $evenement["nomEv"] . '</h1>
                <h4>Merci  '. $_SESSION ["user"]["nom"] . ' ' . $_SESSION["user"]["prenom"].'  de vous être inscrit à cet événement. Voici les détails :</h4>
                <ul>
                    <li><strong>Nom de l\'événement :</strong> ' . $evenement["nomEv"] . '</li>
                    <li><strong>Prix :</strong> ' . $evenement["prixEv"] . ' DT</li>
                    <!-- Formater la date au format jour/mois/année -->
                    <li><strong>Date :</strong> ' . date("d/m/Y", strtotime($evenement["dateEv"])) . '</li>
                    <!-- Formater l\'heure au format heures:minutes -->
                    <li><strong>Heure :</strong> ' . date("H:i", strtotime($evenement["heureEv"])) . '</li>
                    <li><strong>Lieu :</strong> ' . $evenement["lieuEv"] . '</li>
                    <h4 class="encouragement">Rejoignez-nous pour une expérience inoubliable !</h4>
                    
                    
                </ul>
            </div>
        </body>
        </html>';

        // Ajouter le contenu HTML au PDF
        $pdf->writeHTML($html, true, false, true, false, '');

        // Générer le PDF et le télécharger
        $pdf->Output("invitation.pdf", "D");
    }
}
?>
