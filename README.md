# CVVEN — Application de réservation de villages de vacances

CVVEN est une application web permettant de consulter des villages de vacances, leurs chambres et leurs services, puis d'effectuer et de suivre des réservations.

## Technologies

- PHP 8.2 ou supérieur
- CodeIgniter 4
- MySQL ou MariaDB
- Composer
- Bootstrap 5

## Fonctionnalités

### Espace public
- Affichage des villages et de leurs informations.
- Consultation des chambres et des services de chaque village.
- Calcul du prix d'un séjour selon les dates et le nombre de chambres.
- Création, consultation, modification et annulation de réservations.

### Administration
- Tableau de bord.
- Gestion des villages.
- Gestion des chambres.
- Consultation des réservations.

## Installation en local

1. Installer PHP 8.2+, Composer et MySQL/MariaDB.
2. Installer les dépendances :

       composer install

3. Copier le fichier env vers .env :

       cp env .env

   Sous Windows, utiliser : copy env .env

4. Dans .env, configurer au minimum :
   - app.baseURL
   - database.default.hostname
   - database.default.database
   - database.default.username
   - database.default.password

5. Créer la base de données, puis importer database/cvven.sql.
6. Lancer le serveur de développement :

       php spark serve

7. Ouvrir l'adresse affichée par le serveur, généralement http://localhost:8080.

## Tests

Les tests automatisés sont configurés avec PHPUnit :

       composer test

## Organisation du projet

    app/
    ├── Config/            Configuration CodeIgniter
    ├── Controllers/       Contrôleurs du site et de l'administration
    ├── Models/            Modèles liés aux tables de la base de données
    └── Views/
        ├── admin/         Pages d'administration
        ├── auth/          Authentification
        ├── errors/        Pages d'erreur
        └── site/          Pages publiques, classées par fonctionnalité

    database/
    └── cvven.sql          Structure et données de démonstration

    public/
    ├── images/            Images utilisées par les villages
    └── index.php          Point d'entrée public de l'application

    tests/                 Tests automatisés
    writable/              Cache, journaux, sessions et fichiers temporaires

## Déploiement

Configurer le serveur web pour que la racine publique pointe exclusivement vers le dossier public/. Ne pas exposer la racine du dépôt. En production, définir CI_ENVIRONMENT = production dans le fichier .env et vérifier les droits d'écriture du dossier writable/.

> **Sécurité :** l'authentification actuelle est une version de démonstration. Elle doit être remplacée par une authentification sécurisée avant toute mise en production. Ne pas réutiliser les identifiants de démonstration sur un site public.
