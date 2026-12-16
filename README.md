# LAB 8 – Développement d'une API REST CRUD avec PHP et Laravel

## Description du projet

Ce laboratoire consiste à développer une API REST CRUD avec **PHP et Laravel** pour gérer des produits. L'API permet d'effectuer les opérations principales de gestion des données à travers des requêtes HTTP.

## Objectifs

- Maîtriser la création d'une API REST avec Laravel.
- Utiliser les migrations et les modèles Eloquent.
- Développer des contrôleurs API.
- Appliquer la validation des données.
- Implémenter la pagination et le filtrage.
- Gérer les relations entre les tables.

## Technologies utilisées

- PHP 8.3+
- Laravel
- MySQL
- Composer
- Visual Studio Code
- Postman

## Fonctionnalités

- **GET** : Récupérer la liste des produits.
- **GET by ID** : Consulter un produit.
- **POST** : Ajouter un nouveau produit.
- **PUT / PATCH** : Modifier un produit.
- **DELETE** : Supprimer un produit.
- Validation des données.
- Pagination des résultats.
- Filtrage des produits.
- Gestion des relations avec Eloquent.

## Installation et configuration

### 1. Cloner le projet

```bash
git clone <URL_DU_DEPOT>
cd LAB8-Laravel-Products-API
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Configurer le fichier d'environnement

```bash
cp .env.example .env
```

### 4. Générer la clé de l'application

```bash
php artisan key:generate
```

### 5. Configurer la base de données

Modifier les paramètres suivants dans le fichier `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_products
DB_USERNAME=root
DB_PASSWORD=
```

Créer la base de données MySQL avant de continuer.

### 6. Exécuter les migrations

```bash
php artisan migrate
```

### 7. Lancer le serveur Laravel

```bash
php artisan serve
```

L'application sera accessible à l'adresse :

`http://127.0.0.1:8000`

## Tests de l'API

Les différentes routes peuvent être testées avec Postman.

| Méthode | Opération |
|---|---|
| GET | Liste des produits |
| GET | Détails d'un produit |
| POST | Création d'un produit |
| PUT | Modification complète |
| PATCH | Modification partielle |
| DELETE | Suppression d'un produit |

URL de base : `http://127.0.0.1:8000/api`

## Captures d'écran

<img width="572" height="240" alt="Capture d&#39;écran 2026-12-16 151017" src="https://github.com/user-attachments/assets/8f335c43-1fbe-42bf-852e-5b69d17309e9" />
<img width="492" height="467" alt="Capture d&#39;écran 2026-12-16 151024" src="https://github.com/user-attachments/assets/2a9d774e-53e1-42f5-b27a-9e1d79ee8468" />
<img width="744" height="462" alt="Capture d&#39;écran 2026-12-16 151032" src="https://github.com/user-attachments/assets/e9e1944b-5250-4021-98e3-bd72a48239be" />
<img width="440" height="280" alt="Capture d&#39;écran 2026-12-16 151040" src="https://github.com/user-attachments/assets/48b5ea73-d76f-4371-8d08-f3839cd93386" />
<img width="620" height="466" alt="Capture d&#39;écran 2026-12-16 151049" src="https://github.com/user-attachments/assets/dc4b489c-d50e-4f0f-9833-aca65ba46a82" />
<img width="425" height="326" alt="Capture d&#39;écran 2026-12-16 151056" src="https://github.com/user-attachments/assets/b8f583ed-6548-401b-a4ec-9ac31adfc03e" />
<img width="343" height="91" alt="Capture d&#39;écran 2026-12-16 151106" src="https://github.com/user-attachments/assets/48fbe34d-2edc-4c8c-a3b5-4ef5aeb76667" />
<img width="277" height="374" alt="Capture d&#39;écran 2026-12-16 151115" src="https://github.com/user-attachments/assets/ab5349f5-a69e-43f1-875d-68115aa99465" />


## Conclusion

Ce laboratoire m'a permis de mettre en pratique le développement d'une API REST avec Laravel, en utilisant les fonctionnalités essentielles du framework pour la gestion des données, la validation, les migrations et les opérations CRUD.

---

**Projet :** LAB 8 – Laravel Products API  
**Module :** Développement Backend  
**Année universitaire :** 2026–2027
