# DeltaCertif - Plateforme de certifications professionnelles

DeltaCertif est une application Symfony 7 dédiée à la découverte, la préparation et le suivi de certifications professionnelles gratuites ou accessibles en ligne. Le projet centralise un catalogue de certifications, propose des examens d'entraînement, un espace utilisateur, des favoris, des avis, des événements et une interface d'administration complète.

## Objectif du projet

Le travail réalisé vise à transformer une base Symfony en plateforme fonctionnelle autour de trois parcours principaux :

- **Visiteur** : découvrir les certifications, filtrer le catalogue, consulter les détails et les événements.
- **Utilisateur connecté** : créer un compte, gérer son profil, enregistrer des favoris, passer des examens et suivre ses résultats.
- **Administrateur** : piloter le contenu, les questions, les utilisateurs, les avis, les examens, les événements et les paiements depuis EasyAdmin.

## Stack technique

- **Backend** : PHP 8.1+, Symfony 7.0
- **Base de données** : Doctrine ORM, PostgreSQL 15
- **Administration** : EasyAdmin 4
- **Sécurité** : Symfony Security, 2FA TOTP avec Scheb 2FA, remember-me, rôles utilisateur/admin
- **Authentification externe** : OAuth Google via KnpU OAuth2 Client
- **Frontend** : Twig, Tailwind CSS, Stimulus, Webpack Encore
- **Emails** : Symfony Mailer avec templates Twig
- **Paiement** : intégration Stripe côté modèle et repositories
- **Services Docker** : PostgreSQL, Redis, MailHog, MinIO

## Travail réalisé

### Socle applicatif

- Initialisation d'une application Symfony 7 avec structure standard `src/`, `templates/`, `assets/`, `config/`, `public/`.
- Configuration Doctrine ORM, Webpack Encore, Tailwind CSS, Twig, Mailer, Notifier, Messenger et Security.
- Ajout d'un environnement Docker pour les services techniques : PostgreSQL, Redis, MailHog et MinIO.
- Mise en place du build frontend avec `npm run dev`, `npm run watch` et `npm run build`.

### Modèle métier

Les entités principales ont été créées pour couvrir le domaine fonctionnel :

- `Certification` : catalogue des certifications avec organisme, catégorie, niveau, langue, statut, liens, image, statistiques, dates et contenu détaillé.
- `Etape` : étapes associées à une certification.
- `Question` : banque de questions liée aux certifications, avec types QCM simple, QCM multiple et vrai/faux.
- `Examen` : session d'examen utilisateur, score, durée, réponses, état terminé et métadonnées.
- `User` : compte utilisateur avec profil, rôles, OAuth, vérification email et compatibilité 2FA TOTP.
- `Favorite` : relation utilisateur/certification avec contrainte d'unicité.
- `Rating` : avis et notes sur les certifications.
- `Evenement` : webinaires, ateliers, sessions de questions/réponses et networking.
- `Payment` : suivi des paiements Stripe et rattachement possible à un examen.
- `PasswordResetToken` : jetons de réinitialisation de mot de passe.

Des enums métier encadrent les valeurs utilisées dans l'application :

- catégories : cloud, data, développement, sécurité, marketing, IA, autre ;
- organismes : Google, Microsoft, AWS, Meta, IBM, autre ;
- niveaux : débutant, intermédiaire, avancé, expert ;
- langues : FR, EN, ES, DE, multi ;
- statuts : brouillon, publié, archivé ;
- types d'examen, de question et d'événement.

### Catalogue public

- Page d'accueil publique avec mise en avant des certifications populaires et récentes.
- Liste des certifications avec recherche et filtres par organisme, catégorie, niveau et langue.
- Pagination via KnpPaginator.
- Fiche détail d'une certification avec informations structurées, actions utilisateur, notation et accès à la préparation.
- Liste des événements à venir.

### Espace utilisateur

- Tableau de bord utilisateur avec examens récents et événements à venir.
- Gestion du profil et modification du mot de passe.
- Liste des certifications favorites.
- Historique des examens.
- Parcours d'examen :
  - démarrage d'un examen blanc ou complet ;
  - sélection aléatoire de questions validées ;
  - passage de l'examen via interface Twig/Stimulus ;
  - soumission des réponses ;
  - calcul du score ;
  - affichage du résultat.

### Sécurité et comptes

- Inscription avec hashage sécurisé du mot de passe.
- Connexion classique par email/mot de passe.
- Déconnexion et session remember-me.
- Authentification Google OAuth.
- Réinitialisation de mot de passe par token.
- Activation et vérification 2FA TOTP.
- Protection des routes :
  - `/admin` réservé aux administrateurs ;
  - `/user` réservé aux utilisateurs connectés ;
  - `/2fa` réservé au flux 2FA.
- Subscriber de timeout de session.

### Back-office administrateur

Une interface EasyAdmin a été construite pour administrer :

- les certifications ;
- les questions ;
- les événements ;
- les utilisateurs ;
- les examens ;
- les avis ;
- les paiements.

Le menu admin contient aussi des raccourcis pour créer rapidement une certification ou un événement, revenir au site public et se déconnecter.

### Interface et expérience

- Layout global Twig avec navigation et footer réutilisables.
- Composant de carte certification partagé entre accueil, liste et favoris.
- Templates dédiés pour les pages publiques, sécurité, utilisateur, examens, événements et emails.
- Contrôleurs Stimulus pour :
  - menus déroulants ;
  - menu mobile ;
  - favoris asynchrones ;
  - interface d'examen.
- Styles Tailwind centralisés dans `assets/styles/app.css`.
- Logo SVG disponible dans `public/images/deltacertif-logo.svg`.

### Emails et notifications

Des templates email sont présents pour :

- bienvenue après inscription ;
- réinitialisation de mot de passe ;
- résultat d'examen.

Un service `NotificationService` centralise l'envoi des notifications email.

### Données, recherche et repositories

Des repositories spécialisés ont été ajoutés pour isoler la logique de requête :

- recherche et filtrage des certifications publiées ;
- certifications populaires et récentes ;
- récupération des examens récents d'un utilisateur ;
- score moyen par certification ;
- questions aléatoires ou validées ;
- événements à venir ;
- vérification et comptage des favoris ;
- avis moyen ;
- paiement Stripe réussi ;
- token de réinitialisation encore utilisable.

## Installation

### Prérequis

- PHP 8.1 ou supérieur
- Composer
- Node.js et npm
- Docker et Docker Compose
- PostgreSQL si l'application n'est pas lancée via Docker

### Étapes

1. Installer les dépendances PHP :

```bash
php composer.phar install
```

ou, si Composer est disponible globalement :

```bash
composer install
```

2. Installer les dépendances frontend :

```bash
npm install
```

3. Créer le fichier d'environnement local :

```bash
cp .env .env.local
```

Sous Windows PowerShell :

```powershell
Copy-Item .env .env.local
```

4. Configurer les variables utiles dans `.env.local` :

```dotenv
APP_ENV=dev
APP_SECRET=change_me
DATABASE_URL="postgresql://deltacertif:deltacertif_password@127.0.0.1:5432/deltacertif?serverVersion=15&charset=utf8"
MAILER_DSN=smtp://127.0.0.1:1025
REDIS_URL=redis://127.0.0.1:6379
STRIPE_PUBLIC_KEY=pk_test_xxx
STRIPE_SECRET_KEY=sk_test_xxx
STRIPE_WEBHOOK_SECRET=whsec_xxx
OAUTH_GOOGLE_CLIENT_ID=xxx
OAUTH_GOOGLE_CLIENT_SECRET=xxx
```

5. Démarrer les services Docker :

```bash
docker compose up -d
```

6. Créer ou mettre à jour le schéma de base de données.

Le dossier `migrations/` ne contient actuellement pas de migration applicative générée. En développement, vous pouvez synchroniser le schéma avec Doctrine :

```bash
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:schema:update --force --complete
```

Pour une approche plus propre avant livraison, générez une migration :

```bash
php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
```

7. Compiler les assets :

```bash
npm run build
```

8. Lancer le serveur de développement :

```bash
symfony server:start
```

ou :

```bash
php -S 127.0.0.1:8000 -t public
```

L'application est ensuite accessible sur `http://127.0.0.1:8000`.

## Commandes utiles

```bash
npm run dev
npm run watch
npm run build
php bin/console cache:clear
php bin/console debug:router
php bin/console lint:twig templates
php bin/console lint:container
php bin/console doctrine:schema:validate
docker compose logs -f
```

## Routes principales

- `/` : accueil
- `/certifications` : catalogue des certifications
- `/certifications/{slug}` : détail d'une certification
- `/events` : événements
- `/login` : connexion
- `/register` : inscription
- `/forgot-password` : demande de réinitialisation
- `/reset-password/{token}` : nouveau mot de passe
- `/oauth/google` : démarrage OAuth Google
- `/2fa/enable` : activation 2FA
- `/user/dashboard` : tableau de bord utilisateur
- `/user/profile` : profil utilisateur
- `/user/favorites` : favoris
- `/user/exam/history` : historique des examens
- `/admin` : back-office EasyAdmin

## Structure du projet

```text
assets/                 Code frontend, styles Tailwind et contrôleurs Stimulus
config/                 Configuration Symfony et bundles
migrations/             Migrations Doctrine
public/                 Point d'entrée web, images et assets compilés
src/Controller/         Contrôleurs publics, sécurité, utilisateur et admin
src/Entity/             Entités Doctrine
src/Enum/               Enums métier
src/Form/               Formulaires Symfony
src/Repository/         Requêtes métier Doctrine
src/Service/            Services applicatifs
src/EventSubscriber/    Gestion d'événements Symfony
templates/              Templates Twig publics, admin, utilisateur et emails
translations/           Fichiers de traduction
var/                    Cache et logs locaux
```

## État actuel et points d'attention

- Le socle fonctionnel est en place : catalogue, comptes, examens, favoris, avis, événements et administration.
- Les migrations Doctrine applicatives restent à générer pour fiabiliser l'installation sur une nouvelle base.
- La configuration `.env` contient des valeurs de développement ; les secrets doivent être remplacés en production.
- Stripe est modélisé côté données, mais le flux complet de paiement/webhook doit être vérifié selon le besoin métier final.
- Les intégrations OAuth Google et email nécessitent des identifiants réels dans `.env.local`.
- Des données de démonstration ou fixtures peuvent être ajoutées pour faciliter les tests.

## Licence

Projet propriétaire - © 2026 DeltaCertif.
