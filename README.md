# SenCommune

Application web de cartographie communale — projet d'examen L3 MIAGE (Développement Web).

Elle permet aux agents d'une commune de visualiser, dessiner et analyser le territoire communal (zones, équipements publics), et aux citoyens de consulter la carte et de créer des signalements.

---

## Sommaire

- [Partie A — Conception](#partie-a--conception)
- [Contraintes techniques respectées](#contraintes-techniques-respectées)
- [Installation](#installation)
- [Comptes de test](#comptes-de-test)
- [Fonctionnalités par partie du sujet](#fonctionnalités-par-partie-du-sujet)

---

## Partie A — Conception

### 1. Modèle de données

**Zone**

| Attribut | Type | Remarque |
|---|---|---|
| id | integer (PK) | |
| nom | string | |
| type | string | sert au style de la carte (couleur par type) |
| description | text | optionnel |
| geometrie | text | GeoJSON — Polygon |

**Equipement**

| Attribut | Type | Remarque |
|---|---|---|
| id | integer (PK) | |
| nom | string | |
| categorie | string | |
| geometrie | text | GeoJSON — Point |
| photo | string | chemin du fichier, optionnel |

**Signalement**

| Attribut | Type | Remarque |
|---|---|---|
| id | integer (PK) | |
| description | text | |
| categorie | string | |
| geometrie | text | GeoJSON — Point |
| photo | string | chemin du fichier, optionnel |
| statut | string | « en attente » par défaut, puis « traité », « clôturé » |
| utilisateur_id | integer (FK → users) | auteur du signalement |

**Utilisateur** (table `users` de Laravel, étendue)

| Attribut | Type | Remarque |
|---|---|---|
| id | integer (PK) | |
| name | string | |
| email | string | identifiant de connexion |
| password | string | haché |
| telephone | string | optionnel |
| role | string | « citoyen » par défaut, sinon « agent » ou « admin » |

**Historique**

| Attribut | Type | Remarque |
|---|---|---|
| id | integer (PK) | |
| type_objet | string | « Zone », « Equipement » ou « Signalement » |
| id_objet | integer | identifiant de l'objet concerné |
| action | string | création / modification / suppression |
| utilisateur_id | integer (FK → users) | auteur de l'action |
| created_at | datetime | date de l'action |

**Relations**

- Un utilisateur crée 0..\* signalements (`Signalement` → `User`)
- Un utilisateur est concerné par 0..\* entrées d'historique (`Historique` → `User`)

Le lien Équipement → Zone a été volontairement écarté : il n'est pas demandé par le sujet et
nécessiterait un test « point dans polygone », c'est-à-dire un calcul spatial côté serveur, interdit ici.

### 2. Justification du type de champ pour la géométrie

Nous stockons la géométrie de nos entités (Zone, Équipement, Signalement) sous forme de texte au
format GeoJSON, et non avec une extension spatiale comme PostGIS, pour trois raisons.

D'abord, le sujet interdit l'usage d'une extension spatiale.

Ensuite, toute la logique géographique (affichage, dessin, calculs) est assurée côté navigateur par
Leaflet.js, et non par le serveur : la base de données n'a donc pas besoin de comprendre ces
géométries, elle doit juste les stocker.

Enfin, le GeoJSON est le format natif de Leaflet.js : le contrôleur récupère le texte en base et le
transmet tel quel à la vue, qui l'injecte directement pour que Leaflet l'affiche, sans conversion
nécessaire.

### 3. Schéma

Le diagramme de classes UML se trouve dans `docs/diagramme-de-classe.png`.

---

## Contraintes techniques respectées

- Laravel en architecture Blade classique — **aucune API REST**, aucun fichier `routes/api.php`
- Les données sont récupérées par le contrôleur et **injectées dans la page au chargement**
  (via `@json(...)`), sans aucune requête réseau après l'affichage initial
- PostgreSQL standard, **sans extension spatiale**
- Géométries stockées en texte brut (GeoJSON), non interprétées côté serveur
- Cartographie assurée uniquement par Leaflet.js et ses plugins

---

## Installation

### Prérequis

- PHP 8.4+
- Composer
- Node.js et npm
- PostgreSQL

### Étapes

```bash
# 1. Cloner le dépôt
git clone https://github.com/AbdouLakhat/commune-app.git
cd commune-app

# 2. Installer les dépendances
composer install
npm install

# 3. Configurer l'environnement
cp .env.example .env
php artisan key:generate
```

Créer une base PostgreSQL vide (par exemple `commune_db`), puis renseigner le fichier `.env` :

```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=commune_db
DB_USERNAME=postgres
DB_PASSWORD=votre_mot_de_passe
```

```bash
# 4. Créer les tables
php artisan migrate

# 5. Créer le lien pour l'affichage des photos uploadées
php artisan storage:link

# 6. Compiler les assets
npm run dev

# 7. Lancer le serveur (dans un autre terminal)
php artisan serve
```

L'application est accessible sur `http://127.0.0.1:8000`.

---

## Comptes de test

Toute inscription via `/register` crée automatiquement un compte avec le rôle **citoyen** —
c'est volontaire, pour qu'aucun visiteur ne puisse s'attribuer de privilèges.

Pour obtenir un premier **administrateur**, modifier la colonne `role` d'un utilisateur
directement en base :

```sql
UPDATE users SET role = 'admin' WHERE email = 'votre_email';
```

Cet administrateur peut ensuite promouvoir n'importe quel compte en **agent** ou en **admin**
depuis la page « Utilisateurs » de l'application.

### Ce que voit chaque rôle

| | Citoyen | Agent | Admin |
|---|:---:|:---:|:---:|
| Consulter la carte, les zones, les équipements | oui | oui | oui |
| Créer / modifier / supprimer zones et équipements | non | oui | oui |
| Créer un signalement | oui | oui | oui |
| Voir tous les signalements | non (les siens seulement) | oui | oui |
| Changer le statut d'un signalement | non | oui | oui |
| Consulter l'historique | non | non | oui |
| Gérer les rôles des utilisateurs | non | non | oui |

---

## Fonctionnalités par partie du sujet

### Partie B — Backend Laravel

| Point | État | Où regarder |
|---|:---:|---|
| 4. Authentification 3 rôles | fait | Laravel Breeze + colonne `role` sur `users` |
| 5. Restriction d'accès par rôle | fait | `app/Http/Middleware/CheckRole.php`, `routes/web.php` |
| 6. CRUD Zone / Équipement / Signalement | fait | `app/Http/Controllers/`, `resources/views/` |
| 7. Upload de photos | fait | `EquipementController`, `SignalementController` |
| 8. Page de cartographie | fait | `CarteController` + `resources/views/carte/index.blade.php` |
| 9. Historique des modifications | fait | `app/Observers/` (déclarés dans `AppServiceProvider`) |

### Partie C — Cartographie de base

| Point | État |
|---|:---:|
| 10. Carte centrée sur la commune | fait |
| 11. Couches distinctes activables | fait (`L.control.layers`) |
| 12. Style des zones selon le type | fait (fonction `couleurSelonType`) |
| 13. Popup au clic avec attributs et photo | fait |

### Partie D — Fonctionnalités avancées

| Point | État | Plugin |
|---|:---:|---|
| 14. Dessin de géométrie sur la carte | fait | Leaflet.draw |
| 15. Clustering des signalements | fait | Leaflet.markercluster |
| 16. Carte de chaleur (heatmap) | fait | Leaflet.heat |
| 17. Mesure de distance et de surface | fait | Leaflet.draw (`geodesicArea`, `distanceTo`) |
| 18. Import d'un fichier GeoJSON (bonus) | fait | `FileReader` + `L.geoJSON` |

Les formulaires de création et de modification n'exigent pas de saisir du GeoJSON à la main :
la géométrie est dessinée directement sur une carte (polygone pour les zones, clic pour les
points), et convertie automatiquement en GeoJSON dans un champ caché.

Toutes les mesures et l'import de fichier sont exécutés dans le navigateur, sans aucune requête
vers le serveur.

---

**Auteur** — Abdou Lakhat Seck
