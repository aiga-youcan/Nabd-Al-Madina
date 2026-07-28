# 🏙️ Nabd Al-Madina

## 📌 Description

Nabd Al-Madina est une API REST développée avec Laravel permettant aux citoyens de signaler les problèmes urbains (nid-de-poule, éclairage public défectueux, fuite d'eau, déchets, arbre tombé, accessibilité, etc.).

L'objectif principal est de centraliser les signalements et d'utiliser l'intelligence artificielle (Laravel AI) afin de :

- Classifier automatiquement chaque signalement.
- Déterminer son niveau de priorité.
- Estimer son degré d'urgence.
- Identifier le département municipal concerné.
- Détecter les doublons potentiels afin de proposer un regroupement dans un Incident.

Le regroupement proposé par l'IA doit toujours être validé par un agent municipal.

---

# Technologies

- Laravel 13
- PHP 8.3+
- MySQL
- Laravel Sanctum
- Laravel AI
- API Resources
- Form Requests
- Policies & Gates
- Postman

---

# Fonctionnalités

## Authentification

- Inscription
- Connexion
- Déconnexion
- Authentification Sanctum

---

## Gestion des utilisateurs

Deux rôles :

- Citoyen
- Agent municipal

Permissions :

### Citoyen

- Créer un signalement
- Voir uniquement ses signalements

### Agent

- Voir tous les signalements
- Modifier le statut
- Affecter un département
- Valider un regroupement
- Gérer les incidents

---

## Signalements

Chaque signalement possède :

- Description
- Latitude
- Longitude
- Photo (optionnelle)
- Catégorie
- Priorité
- Urgence
- Résumé IA
- Département
- Statut

---

## Incidents

Un Incident regroupe plusieurs signalements concernant le même problème.

Un signalement peut appartenir à un seul Incident.

---

## Départements

Exemples :

- Voirie
- Eau
- Éclairage
- Espaces verts
- Accessibilité

---

# Intelligence Artificielle

Lors de la création d'un signalement :

L'IA extrait automatiquement :

- category
- priority
- urgency
- summary
- department

Exemple :

Entrée :

> Il y a un énorme trou devant l'école Mohammed V.

Sortie :

```json
{
    "category":"Voirie",
    "priority":"high",
    "urgency":5,
    "summary":"Nid-de-poule devant une école",
    "department":"Voirie"
}
```

---

# Détection des doublons

Après la classification :

Le système recherche :

- Même catégorie
- Signalements ouverts
- Rayon de 500 mètres

Ces résultats sont envoyés à l'IA.

L'IA retourne :

```json
[
    {
        "id":12,
        "score":94,
        "duplicate":true
    }
]
```

L'agent municipal décide ensuite :

- créer un Incident
- rattacher au même Incident
- ignorer la suggestion

---

# Base de données

## Users

- id
- name
- email
- password
- role

---

## Signalements

- id
- user_id
- incident_id
- departement_id
- description
- latitude
- longitude
- photo
- category
- priority
- urgency
- summary
- status

---

## Incidents

- id
- titre
- description

---

## Departements

- id
- nom
- description

---

# Relations

User

1 ---- N Signalement

Departement

1 ---- N Signalement

Incident

1 ---- N Signalement

---

# Installation

Cloner le projet

```bash
git clone https://github.com/organisation/Nabd-Al-Madina.git
```

Installer les dépendances

```bash
composer install
```

Copier le fichier .env

```bash
cp .env.example .env
```

Générer la clé

```bash
php artisan key:generate
```

Configurer la base de données.

Exécuter les migrations

```bash
php artisan migrate
```

Exécuter les seeders

```bash
php artisan db:seed
```

Installer Sanctum

```bash
php artisan install:api
```

Lancer le serveur

```bash
php artisan serve
```

---

# Variables d'environnement

```
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

OPENAI_API_KEY=

AI_MODEL=
```

---

# API Endpoints

## Auth

POST /api/register

POST /api/login

POST /api/logout

---

## Signalements

GET /api/signalements

POST /api/signalements

GET /api/signalements/{id}

PUT /api/signalements/{id}

DELETE /api/signalements/{id}

---

## Incidents

GET /api/incidents

POST /api/incidents

PUT /api/incidents/{id}

DELETE /api/incidents/{id}

---

## Départements

GET /api/departements

POST /api/departements

PUT /api/departements/{id}

DELETE /api/departements/{id}

---

## Similarité

GET /api/signalements/{id}/similaires

POST /api/incidents/merge

---

# Réponse HTTP

200 OK

201 Created

401 Unauthorized

403 Forbidden

404 Not Found

422 Validation Error

500 Internal Server Error

---

# Tests

Les endpoints peuvent être testés avec Postman.

Une collection Postman est fournie.

---

# Équipe

Projet réalisé dans le cadre de la formation Développeur Web et Web Mobile.

CivicTech 2026.