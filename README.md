# Nawarni — Module Gestion des événements et des sponsors

Nawarni est une application web développée en équipe (projet Web, ESPRIT). Ce dépôt contient **ma branche : le module de gestion des événements et des sponsors**, avec le reste du code nécessaire pour le faire tourner.

## Technologies
PHP (PDO, architecture MVC) · MySQL · JavaScript · HTML/CSS · Bootstrap · TCPDF (génération de PDF) · Twilio (SMS) · Google reCAPTCHA

## Ma contribution

### Gestion des événements
- CRUD complet : ajout, liste, modification et suppression d'un événement
- Champs gérés : nom, description, prix, date, heure, durée, lieu, nombre de places et image (upload)
- Liste des événements triée par date, avec affichage de l'heure formatée
- Contrôle de saisie côté client en JavaScript (`controleEv.js`) : longueur du nom et de la description, format du prix, de la durée et de la date, champs obligatoires

### Gestion des sponsors
- CRUD complet : ajout, liste, modification et suppression d'un sponsor
- Champs gérés : nom, logo (upload), montant, contact et adresse
- Liste des sponsors triée par ordre alphabétique

### Lien entre événements et sponsors
- Association d'un ou plusieurs sponsors à un événement à la création (table `sponsorer`)
- Recherche des événements sponsorisés par un sponsor donné (`searchEvent.php`)

### Participation aux événements
- Inscription d'un utilisateur à un événement avec contrôles : identifiant utilisateur existant, places disponibles, date de l'événement non dépassée
- Décrémentation automatique du nombre de places et enregistrement de l'heure d'inscription (table `participation`)
- Liste des participants par événement, obtenue par jointure entre les tables `participation`, `user` et `evenement`
- Génération d'un reçu d'inscription / invitation au format PDF avec TCPDF (`generateReceipt.php`)

## Structure du projet
- `Model/` : classes `Evenement`, `Sponsors` et `user`
- `Controller/` : `EvenementC`, `SponsorsC` et `userC` (requêtes SQL préparées via PDO)
- `view/` : pages front-office et back-office
- `config.php` : connexion PDO à MySQL (base `nawarni`, configuration locale XAMPP)

Tables MySQL utilisées : `evenement`, `sponsors`, `sponsorer`, `participation`, `user`.

## Lancer le projet en local
1. Installer XAMPP, démarrer Apache et MySQL
2. Créer une base de données MySQL nommée `nawarni`
3. Copier le projet dans le dossier `htdocs` et ouvrir `http://localhost/<nom-du-dossier>/view/`
4. (Optionnel) SMS : `composer require twilio/sdk`, puis renseigner `VOTRE_ACCOUNT_SID` et `VOTRE_AUTH_TOKEN` dans `view/sms.php` et `view/verify_phone.php`
5. (Optionnel) reCAPTCHA : renseigner la clé secrète à la place de `VOTRE_CLE_SECRETE_RECAPTCHA` dans `view/submit.php` et `view/src/html/loginback.php`

