# Workopia

Application web de consultation d’offres d’emploi, construite avec Laravel et Blade. Le projet est en cours de développement.

## Fonctionnalités actuelles

- Page d’accueil avec accès aux offres.
- Liste des offres enregistrées en base de données.
- Page de détail d’une offre, dont l’affichage se limite actuellement au titre.
- Formulaire de création d’offre avec titre et description.
- Composants Blade réutilisables : mise en page, navigation responsive, bannière et pied de page.
- Données de démonstration générées avec des factories et un seeder.

L’enregistrement du formulaire n’est pas encore implémenté : la méthode `JobController::store()` est vide. La modification, la suppression, l’authentification et la recherche d’offres ne sont pas encore disponibles.

## Stack technique

| Élément | Version utilisée |
| --- | --- |
| PHP | 8.5 |
| Laravel | 13 |
| Templates | Blade |
| Styles | Tailwind CSS 4 |
| Compilation des assets | Vite 8 |
| Base de données par défaut | SQLite |
| Tests | PHPUnit 12 |

Les versions exactes des dépendances sont verrouillées dans `composer.lock` et `package-lock.json`.

## Prérequis

- PHP 8.5 avec les extensions requises par Composer, dont PDO SQLite pour la configuration par défaut.
- Composer 2.
- Node.js 24 et npm pour les assets et le lancement de l’environnement de développement.

## Installation locale

Depuis la racine d’une nouvelle copie du projet :

```bash
composer install
cp .env.example .env
php artisan key:generate --no-interaction
touch database/database.sqlite
php artisan migrate --no-interaction
npm ci
npm run build
```

La copie de `.env.example` et la génération de clé servent à la première installation. Si un fichier `.env` est déjà configuré, conserver ses valeurs.

La configuration fournie utilise SQLite ainsi que la base de données pour les sessions, le cache et les files d’attente. Aucun serveur MySQL ou Redis n’est nécessaire pour ce démarrage.

Pour personnaliser l’application, adapter notamment `APP_NAME`, `APP_URL` et les variables `DB_*` dans `.env`. Ne pas versionner ce fichier.

### Données de démonstration

Sur une base fraîchement migrée, exécuter :

```bash
php artisan db:seed --no-interaction
```

Le seeder crée 10 utilisateurs, dont `test@example.com`, et 50 offres rattachées à ces utilisateurs. Il n’est pas conçu pour être relancé sur les mêmes données : l’adresse de cet utilisateur doit être unique.

La migration `2026_11_27_191000_add_fiedls_to_job_listing_table.php` vide la table des offres avant de modifier sa structure. Sauvegarder les données si elle doit être appliquée à une base existante.

## Lancement en développement

```bash
composer run dev
```

Cette commande démarre le serveur PHP, le traitement des files d’attente, le suivi des logs et Vite. Ouvrir l’adresse affichée par le serveur PHP dans le terminal. Arrêter les processus avec `Ctrl+C`.

Pour lancer uniquement le serveur PHP et Vite, utiliser deux terminaux :

```bash
php artisan serve --no-interaction
```

```bash
npm run dev
```

## Routes de l’application

| Méthode | Chemin | Fonction |
| --- | --- | --- |
| GET | `/` | Accueil |
| GET | `/jobs` | Liste des offres |
| GET | `/jobs/create` | Formulaire de création |
| GET | `/jobs/{job}` | Détail d’une offre |
| POST | `/jobs` | Route prévue pour l’enregistrement, à implémenter |

## Tests et commandes utiles

```bash
# Exécuter les tests existants
php artisan test --compact --no-interaction

# Afficher les routes de l’application
php artisan route:list --except-vendor --no-interaction

# Compiler les assets
npm run build
```

Les tests actuels couvrent uniquement une assertion unitaire d’exemple et la réponse HTTP de la page d’accueil. Les parcours de gestion des offres restent à couvrir.

Si les styles ne s’affichent pas ou si le manifeste Vite est introuvable, lancer `npm run dev` pendant le développement ou reconstruire les assets avec `npm run build`.

## Organisation du projet

| Chemin | Rôle |
| --- | --- |
| `app/Http/Controllers/` | Contrôleurs de l’accueil et des offres |
| `app/Models/` | Modèles `Job` et `User` ; les offres utilisent la table `job_listing` |
| `app/View/Components/` | Classes des composants Blade |
| `resources/views/` | Pages et vues des composants |
| `resources/css/` et `resources/js/` | Sources des assets |
| `routes/web.php` | Routes web |
| `database/migrations/` | Structure de la base de données |
| `database/factories/` et `database/seeders/` | Génération des données de démonstration |
| `tests/` | Tests unitaires et fonctionnels |
