# Democrapi

API et site web sur le jeu **Helldivers 2** : un bestiaire des ennemis et l'état des planètes.
Projet réalisé à l'ESIG.

L'objectif est de proposer un contenu à jour en croisant plusieurs sources. Pour l'instant, une seule source est utilisée, pour les planètes.

L'API répond uniquement depuis sa base de données locale : elle n'appelle jamais une source externe au moment d'une requête.

## Fonctionnalités

- **Bestiaire** : liste, fiche, ajout, modification et suppression d'ennemis (Terminids, Automatons, Illuminate)
- **Planètes** : import depuis [Helldivers Training Manual](https://helldiverstrainingmanual.com), liste et détail
- **API REST** en JSON
- **Protection par clé d'API** pour tout ce qui modifie le bestiaire

## Prérequis

- PHP 8.3 ou plus récent
- Composer
- MySQL (inclus dans Laragon)

## Installation

1. Cloner le dépôt et installer les dépendances :

   ```powershell
   git clone https://github.com/G4rv13l/DemocrAPI.git
   cd DemocrAPI
   composer install
   ```

2. Créer le fichier de configuration et la clé de l'application :

   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```

3. Dans `.env`, choisir une clé d'API longue et secrète, et vérifier les accès à MySQL :

   ```ini
   DEMOCRAPI_API_KEY=ma-cle-secrete
   DB_DATABASE=democrapi
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Créer une base de données vide nommée `democrapi`, puis les tables et les ennemis de départ :

   ```powershell
   php artisan migrate --seed
   ```

5. Importer les planètes :

   ```powershell
   php artisan planets:import
   ```

6. Démarrer le serveur :

   ```powershell
   php artisan serve
   ```

Le site est alors disponible sur http://localhost:8000.

## Pages du site

| Adresse | Contenu |
|---|---|
| `/planets` | Liste des planètes |
| `/planets/{index}` | Détail d'une planète |
| `/enemies` | Bestiaire |
| `/enemies/create` | Ajouter un ennemi |
| `/enemies/{id}` | Fiche d'un ennemi |
| `/enemies/{id}/edit` | Modifier ou supprimer un ennemi |

## API

| Méthode | Route | Rôle | Clé d'API |
|---|---|---|---|
| GET | `/api/ping` | Vérifier que l'API répond | non |
| GET | `/api/planets` | Liste des planètes | non |
| GET | `/api/planets/{index}` | Une planète | non |
| GET | `/api/factions` | Liste des factions ennemies | non |
| GET | `/api/factions/{faction}/enemies` | Ennemis d'une faction (`terminids`, `automatons` ou `illuminate`) | non |
| GET | `/api/enemies` | Liste des ennemis | non |
| GET | `/api/enemies/{id}` | Un ennemi | non |
| POST | `/api/enemies` | Ajouter un ennemi | **oui** |
| PUT | `/api/enemies/{id}` | Modifier un ennemi | **oui** |
| DELETE | `/api/enemies/{id}` | Supprimer un ennemi | **oui** |

La clé se transmet dans l'en-tête `X-API-Key`.

### Champs d'un ennemi

| Champ | Obligatoire | Règle |
|---|---|---|
| `name` | oui | 100 caractères maximum, unique |
| `faction` | oui | `terminids`, `automatons` ou `illuminate` |
| `description` | non | 2000 caractères maximum |
| `health` | non | nombre entier de 1 à 1 000 000 |

### Exemple (PowerShell)

```powershell
$entetes = @{ "X-API-Key" = "ma-cle-secrete"; "Accept" = "application/json" }
$ennemi  = @{ name = "Stalker"; faction = "terminids" }

Invoke-RestMethod -Method Post -Uri http://localhost:8000/api/enemies -Headers $entetes -Body $ennemi
```

Réponse (`201`) :

```json
{
  "data": {
    "id": 17,
    "name": "Stalker",
    "faction": "terminids",
    "description": null,
    "health": null
  }
}
```

### Codes de réponse

| Code | Signification |
|---|---|
| 200 | Succès |
| 201 | Ennemi créé |
| 204 | Ennemi supprimé |
| 401 | Clé d'API absente ou incorrecte |
| 404 | Ressource introuvable |
| 422 | Données invalides |

## Tests

```powershell
php artisan test
```

## À venir

- Import planifié à intervalle régulier
- Agrégation de plusieurs sources, y compris pour les ennemis
- Portail administrateur pour importer des fichiers JSON
