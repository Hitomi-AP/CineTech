
# Projet Symfony – Gestion des locations

## Présentation du projet

Ce projet est une application web développée avec Symfony permettant de gérer des données liées aux utilisateurs, aux films et aux locations.

Le projet est suivi dans le cadre d'une démarche de Tierce Maintenance Applicative (TMA), avec un travail de correction, de sécurisation et d'évolution progressive.

## Technologies utilisées

- **PHP** : langage de programmation
- **Symfony** : framework PHP
- **Doctrine ORM** : gestion des entités et de la base de données
- **PostgreSQL** : système de gestion de base de données
- **Composer** : gestion des dépendances
- **PHPUnit** : tests automatisés
- **Git / GitHub** : gestion des versions

## Prérequis

Avant d'installer le projet, vérifier que les outils suivants sont disponibles :

- PHP (version compatible avec le projet)
- Composer
- Symfony CLI (facultatif)
- PostgreSQL
- Git

## Installation

### 1. Cloner le dépôt

```bash
git clone URL_DU_DEPOT
```

### 2. Accéder au projet

```bash
cd NOM_DU_PROJET
```

### 3. Installer les dépendances

```bash
composer install
```

### 4. Configurer l'environnement

Créer ou modifier le fichier `.env.local` pour renseigner les paramètres de connexion à la base de données.

Exemple :

```env
DATABASE_URL="postgresql://utilisateur:motdepasse@127.0.0.1:5432/nom_base?serverVersion=16&charset=utf8"
```

Adapter les paramètres à votre installation.

### 5. Créer la base de données

```bash
php bin/console doctrine:database:create
```

### 6. Exécuter les migrations

```bash
php bin/console doctrine:migrations:migrate
```

### 7. Lancer le serveur

```bash
symfony server:start
```

L'application est ensuite accessible à l'adresse :

`https://127.0.0.1:8000`

## Structure du projet

```text
projet/
├── config/          # Configuration Symfony
├── migrations/      # Migrations de la base de données
├── public/          # Point d'entrée de l'application
├── src/
│   ├── Controller/  # Contrôleurs
│   ├── Entity/      # Entités Doctrine
│   ├── Form/        # Formulaires Symfony
│   ├── Repository/  # Requêtes en base de données
│   └── ...
├── templates/       # Templates Twig
├── tests/           # Tests automatisés
├── var/             # Cache et logs
├── vendor/          # Dépendances Composer
└── .env             # Configuration générale
```

## Maintenance TMA

Le projet suit une démarche de maintenance organisée autour de quatre catégories :

- **Corrective :** correction des anomalies.
- **Préventive :** prévention des problèmes et mises à jour.
- **Évolutive :** ajout de nouvelles fonctionnalités.
- **Adaptative :** adaptation aux évolutions techniques.

Chaque ticket est qualifié selon son type, sa sévérité et sa priorité avant d'être planifié dans une version.

## Gestion des versions

| Version | Description |
|---|---|
| v1.0.0 | Version initiale du projet |
| v1.0.1 | Corrections et améliorations |
| v1.1.0 | Ajout d'une nouvelle fonctionnalité |
| v2.0.0 | Évolutions majeures prévues |

## Gitflow

Le projet utilise une organisation des branches inspirée de Gitflow :

- `main` : versions stables.
- `develop` : branche de développement.
- `feature/*` : nouvelles fonctionnalités.
- `fix/*` : corrections d'anomalies.
- `release/*` : préparation des livraisons.

Les modifications sont vérifiées avant leur fusion dans les branches principales.

## Sécurité

Plusieurs mécanismes de sécurité sont prévus ou vérifiés dans le projet :

- `#[Assert]` : validation des données.
- `#[IsGranted]` : contrôle des autorisations.
- CSRF : protection des formulaires.
- Anti-IDOR : contrôle de l'accès aux ressources.
- Protection XSS : échappement des données affichées.
- `composer audit` : vérification des vulnérabilités des dépendances.

## Tests

Pour exécuter les tests automatisés :

```bash
php bin/phpunit
```

Pour vérifier les dépendances :

```bash
composer audit
```

## Maintenance et évolutions

Les anomalies et demandes d'évolution sont suivies dans un tableau Kanban.

Chaque modification passe par les étapes suivantes :

1. Création ou qualification du ticket.
2. Création d'une branche Git.
3. Développement de la modification.
4. Exécution des tests.
5. Relecture et validation de la Pull Request.
6. Livraison de la version.

## Auteur

Projet réalisé dans le cadre d'un travail de développement et de maintenance applicative.

**Dernière mise à jour :** Décembre 2026
