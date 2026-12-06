# Déploiement en production

## Prérequis serveur

- PHP 8.3 ou plus récent, avec PDO PostgreSQL (`pdo_pgsql`) et les extensions requises par Laravel.
- PostgreSQL, Composer et HTTPS.
- Le dossier public du site doit pointer vers `public/`, jamais vers la racine du projet.
- Un processus Laravel Queue actif pour envoyer les notifications de réservation.

## Avant le premier déploiement

1. Créer une base PostgreSQL et un utilisateur dédiés sur l’hébergeur.
2. Faire une sauvegarde complète de toute base existante avant de la transférer ou de la modifier. Restaurer une sauvegarde dans une base vide ; ne pas importer par-dessus une base de production déjà remplie.
3. Copier `.env.production.example` vers `.env` sur le serveur. Renseigner le domaine HTTPS, la base, SMTP et les coordonnées d’Idy. Générer `APP_KEY` une seule fois sur le serveur (`php artisan key:generate`) et conserver cette clé lors des mises à jour.
4. Installer les dépendances PHP et construire les assets :

   ```sh
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   ```

5. Après avoir vérifié la sauvegarde et la connexion à la bonne base, appliquer uniquement les migrations :

   ```sh
   php artisan migrate --force
   ```

   Cette version supprime volontairement l’ancienne colonne `prix`. Ne pas exécuter `migrate:fresh`, `migrate:refresh`, `db:wipe` ni `db:seed` sur une base contenant des données. Le seeder du catalogue met à jour les excursions existantes.

6. Activer un worker qui reste démarré afin que les e-mails en file d’attente soient envoyés :

   ```sh
   php artisan queue:work database --sleep=3 --tries=3 --timeout=90
   ```

   Le configurer comme processus supervisé chez l’hébergeur ; le lancer manuellement dans une session SSH ne suffit pas. Après chaque déploiement de code, redémarrer les workers avec `php artisan queue:restart`.

7. Mettre les caches Laravel à jour après avoir configuré `.env` :

   ```sh
   php artisan optimize
   ```

## Vérifications après déploiement

- Vérifier `/up`, la page d’accueil, le catalogue, une fiche excursion et le formulaire de demande.
- Envoyer une demande réelle de faible risque et confirmer qu’elle est enregistrée dans la base, reçue par WhatsApp et/ou envoyée à l’adresse configurée par e-mail.
- Vérifier les logs Laravel et la file `failed_jobs` si la notification n’arrive pas.
- Configurer des sauvegardes PostgreSQL automatiques chez l’hébergeur et tester périodiquement leur restauration.

Ne jamais versionner `.env`, les identifiants SMTP, les identifiants de base ou une clé `APP_KEY` réelle.
