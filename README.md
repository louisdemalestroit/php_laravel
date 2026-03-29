# Meet-Up Manager



## Installation

1. Installer les dépendances :
composer install (uniquement pour cet exercice car composer n'était pas encore installer)

2. Configurer la base de données dans .env

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=root

3. Générer la clé :
php artisan key:generate

4. Lancer les migrations et seeders :
php artisan migrate --seed

5. Lancer le serveur :
php artisan serve
puis ouvrez la page internet : http://127.0.0.1:8000


## Base de données

Créer une base MySQL nommée `laravel_db`.

## Fonctionnalités

- Liste des salles
- Réservation d'une salle
- Vérification des conflits de réservation

## Résultats
Le code permet d’afficher une page sur laquelle un utilisateur peut saisir une salle, une date et un horaire afin de planifier une réunion.

Il permet également d’afficher les informations des réunions déjà présentes dans la base de données lorsque l’utilisateur saisit ses données.

Le programme vérifie les conflits et affiche une erreur si un utilisateur tente de réserver une salle déjà occupée sur un créneau horaire qui se chevauche avec une réunion existante.