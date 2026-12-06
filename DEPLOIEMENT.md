# Déploiement en production sur Render

## Variables Render

Le fichier [`render.env.example`](render.env.example) est un modèle au format `.env`, importable depuis la page **Environment** du service Render. Remplacer d’abord les valeurs entre chevrons. Render accepte l’import groupé des variables depuis un fichier `.env`.

- `APP_KEY` : coller la valeur générée par `php artisan key:generate --show` ; ne jamais reprendre la clé locale.
- `APP_URL` : remplacer par l’URL HTTPS créée par Render, par exemple `https://nom-du-service.onrender.com`.
- `DATABASE_URL` : coller l’**Internal Database URL** de la base PostgreSQL Render. Le projet la lit avec `DB_CONNECTION=pgsql`.
- SMTP : renseigner un véritable fournisseur et ses identifiants. Le `.env` local utilise `MAIL_MAILER=log`, donc il ne peut pas envoyer les demandes en production.
- `AGENCE_EMAIL` et `AGENCE_WHATSAPP` : renseigner les coordonnées réelles d’Idy ; elles ne sont pas configurées dans le `.env` local.

Le dépôt contient un `Dockerfile` Laravel avec PHP-FPM, Nginx et la compilation Vite. À la création du Web Service Render, choisir **Docker**, laisser **Root Directory** vide si `teranga-excursions` est le dépôt connecté, conserver `Dockerfile` comme Dockerfile Path et laisser Docker Command vide. Les commandes Build et Start du formulaire Node ne s’appliquent pas. Le conteneur écoute sur `10000` ; configurer aussi le health check Render sur `/up`.

Render recommande Docker pour les applications PHP, qui ne font pas partie de ses runtimes natifs. Son image `serversideup/php` réunit PHP-FPM et Nginx, et permet de configurer le port Nginx par variable d’environnement.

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

   Avec le Dockerfile Render, Composer et Vite sont déjà installés/compilés pendant la création de l’image ; ces commandes ne sont pas à saisir comme Build Command.

5. Après avoir vérifié la sauvegarde et la connexion à la bonne base, appliquer uniquement les migrations :

   ```sh
   php artisan migrate --force
   ```

   Cette version supprime volontairement l’ancienne colonne `prix`. Ne pas exécuter `migrate:fresh`, `migrate:refresh`, `db:wipe` ni `db:seed` sur une base contenant des données. Le seeder du catalogue met à jour les excursions existantes.

6. Activer un worker qui reste démarré afin que les e-mails en file d’attente soient envoyés :

   ```sh
   php artisan queue:work database --sleep=3 --tries=3 --timeout=90
   ```

   Sur Render, créer un **Background Worker** Docker utilisant le même dépôt, le même Dockerfile et le même environnement que le Web Service, puis définir son Docker Command à cette commande. Le lancer manuellement dans une session SSH ne suffit pas. Après chaque déploiement de code, redémarrer les workers avec `php artisan queue:restart`.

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
