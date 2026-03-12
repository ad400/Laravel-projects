# Mini Reseau Social (Laravel)

Mini application Laravel type reseau social.

## Fonctionnalites

- Authentification: inscription, connexion, deconnexion
- Posts: creer, afficher, modifier, supprimer (uniquement ses propres posts)
- Likes: liker / retirer le like sur un post
- UX: actions en AJAX (like, suppression, ajout) avec fallback sans JS

## Securite (exercice)

- Routes protegees par un middleware personnalise (pas le middleware Laravel "auth")
- Update/Delete securises via Policy (un utilisateur ne peut modifier/supprimer que ses posts)

## Stack

- Laravel 12
- PHP >= 8.2
- SQLite (par defaut)

## Installation

1. Installer dependances PHP:

   - `composer install`

2. Creer le fichier d'environnement:

   - `copy .env.example .env`
   - `php artisan key:generate`

3. Base de donnees:

   - `php artisan migrate`

## Lancer le projet

- Serveur:

  - `php artisan serve`

## Assets (Vite)

Le projet fonctionne meme si `public/build/manifest.json` n'existe pas (fallback CSS). Pour activer Tailwind/Vite:

- Dev:
  - `npm.cmd install`
  - `npm.cmd run dev`

- Build:
  - `npm.cmd install`
  - `npm.cmd run build`

Note: sur certains Windows, `npm` peut etre bloque par PowerShell policy. Utilisez `npm.cmd`.

## Tests

- `php artisan test`

## Routes

- `GET /register`, `POST /register`
- `GET /login`, `POST /login`
- `POST /logout`
- `GET /posts`, `POST /posts`
- `GET /posts/{post}/edit`, `PUT /posts/{post}`
- `DELETE /posts/{post}`
- `POST /posts/{post}/like`