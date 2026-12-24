# Kari II

## Présentation du projet

Kari II est une application web de gestion d'une agence de location de voitures.

L'application permet de gérer les clients, les véhicules, les réservations, les paiements et les entretiens.

## Technologies utilisées

- **PHP** : développement côté serveur (programmation procédurale).
- **MySQL** : gestion de la base de données.
- **PDO** : connexion entre PHP et MySQL.
- **HTML5** : structure des pages web.
- **CSS3** : mise en forme de l'interface.

## Configuration de la base de données

Le projet utilise MySQL et PDO pour gérer la connexion à la base de données.

## Structure de la base de données

La base de données `kraya` contient cinq tables :

| Table | Description |
|---|---|
| `client` | Gestion des clients |
| `vehicule` | Gestion des véhicules |
| `reservation` | Gestion des réservations |
| `paiement` | Enregistrement des paiements |
| `entretien` | Suivi des entretiens des véhicules |

### Relations entre les tables

- `client` → `reservation` : un client peut avoir plusieurs réservations.
- `vehicule` → `reservation` : un véhicule peut être associé à plusieurs réservations.
- `reservation` → `paiement` : une réservation peut avoir plusieurs paiements.
- `vehicule` → `entretien` : un véhicule peut avoir plusieurs entretiens.

### Contraintes de la base de données

Le schéma utilise plusieurs contraintes pour garantir l'intégrité des données :

- **PRIMARY KEY** : identifiant unique pour chaque enregistrement.
- **FOREIGN KEY** : garantit la cohérence des relations entre les tables.
- **UNIQUE** : empêche les doublons sur les numéros de téléphone, les immatriculations et certaines combinaisons de réservation.
- **CHECK** : contrôle les montants, les dates, les statuts et les modes de paiement.
- **ON DELETE CASCADE** : la suppression d'une réservation entraîne automatiquement la suppression de ses paiements associés.

### Fichier SQL

Le fichier `database/base.sql` contient la structure de la base de données, sans les données.

Pour créer la base et ses tables :

```bash
mysql -u root -p < database/base.sql
```

**Attention :** le fichier contient des instructions `DROP TABLE IF EXISTS`. Son importation dans une base existante peut supprimer les tables concernées et leurs données.

### Vérification du schéma

Le fichier `database/base.sql` a été testé avec succès dans une base de données temporaire.

Les vérifications ont confirmé :

- La création des cinq tables.
- La présence des clés primaires et des contraintes.
- La création des quatre relations par clés étrangères.
- L'absence de données dans le fichier d'exportation (`--no-data`).

La base de données temporaire utilisée pour ce test a été supprimée après validation.

### Prérequis

- PHP 8 ou version supérieure.
- MySQL 8.
- L'extension PDO MySQL activée.

### Installation

1. Importer le fichier `database/base.sql` pour créer la base de données `kraya` et ses cinq tables.

   ```bash
   mysql -u root -p < database/base.sql
   ```

2. Configurer les paramètres de connexion dans `config/db.php` :
   - Hôte : `127.0.0.1`
   - Port : `3306`
   - Nom de la base de données : `kraya`
   - Utilisateur : `root`
   - Mot de passe : à configurer selon l'environnement local.

**Sécurité :** Le fichier `config/db.php` contient les informations locales de connexion. Il est exclu du suivi Git à l'aide de `.gitignore` afin de ne pas exposer les identifiants de la base de données.

## Structure du projet

```text
Kari II/
├── clients/
├── config/
├── database/
├── entretiens/
├── includes/
├── paiements/
├── reservations/
├── vehicules/
├── index.php
└── README.md
```

## État du projet

Projet en cours de développement.