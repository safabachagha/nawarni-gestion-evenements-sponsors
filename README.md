# Nawarni — Gestion des événements et des sponsors

Application web (PHP, architecture MVC) développée en équipe dans le cadre du projet Web à ESPRIT.
Ce dépôt contient la branche **gestion des événements et des sponsors**.

## Structure
- `Model/` : classes métier et accès aux données
- `Controller/` : logique applicative
- `view/` : pages front-office et back-office
- `config.php` : connexion PDO à MySQL (base `nawarni`, configuration locale XAMPP)

## Lancer le projet
1. Installer XAMPP et créer une base MySQL `nawarni`
2. Copier le projet dans `htdocs`
3. Pour l'envoi de SMS (optionnel) : `composer require twilio/sdk`, puis renseigner
   `VOTRE_ACCOUNT_SID` et `VOTRE_AUTH_TOKEN` dans `view/sms.php` et `view/verify_phone.php`
   (valeurs à ne jamais publier)

## Ma contribution
_À compléter : décris ici ce que tu as réalisé (CRUD événements, gestion des sponsors, ...)._
