# API Tasques — Laravel + Sanctum

Projecte final del Mòdul 0613 – Desenvolupament web en entorn servidor.
API REST desenvolupada amb Laravel i autenticació via Sanctum.

---

## Estructura MVC

**Models** (`app/Models/`)
- `User.php` — usuari autenticat, té moltes tasques
- `Task.php` — tasca, pertany a un usuari i a una categoria
- `Category.php` — categoria, té moltes tasques

**Controladors** (`app/Http/Controllers/Api/`)
- `AuthController.php` — gestiona register, login i logout via Sanctum
- `TaskController.php` — gestiona el CRUD complet de tasques

**Rutes** (`routes/api.php`) — dues zones:
- Públiques: `/register`, `/login`
- Protegides amb `auth:sanctum`: `/logout`, tot el CRUD de `/tasks`

---

## Relacions Eloquent

```
User       → hasMany    → Task
Task       → belongsTo  → User
Task       → belongsTo  → Category
Category   → hasMany    → Task
```

---

## Flux d'autenticació (Sanctum)

1. L'usuari fa `POST /api/register` → es crea el compte
2. Fa `POST /api/login` → rep un **token**
3. Totes les crides següents porten `Authorization: Bearer {token}`
4. `POST /api/logout` → el token s'esborra de la base de dades

---

## CRUD de tasques

| Mètode | Ruta | Acció |
|---|---|---|
| GET | `/api/tasks` | Llistar tasques de l'usuari |
| POST | `/api/tasks` | Crear tasca |
| GET | `/api/tasks/{id}` | Veure una tasca |
| PUT | `/api/tasks/{id}` | Editar tasca |
| DELETE | `/api/tasks/{id}` | Eliminar tasca |

Cada usuari **només veu les seves pròpies tasques** — el controlador filtra sempre per `$request->user()->tasks()`.

---

## Validació

Al `store` i `update` es valida:
- `nom` — obligatori, string
- `categoria_id` — obligatori, ha d'existir a la taula `categories`

---

## Filtres (Nivell 3)

El `GET /api/tasks` accepta query params opcionals:

| Paràmetre | Exemple | Descripció |
|---|---|---|
| `categoria` | `?categoria=1` | Filtra per categoria |
| `order` | `?order=desc` | Ordena per data de creació |
| `page` | `?page=1` | Paginació de 5 en 5 |

Exemple combinat:
```
GET /api/tasks?categoria=1&order=desc&page=1
```

---

## Base de dades

Les taules es creen amb **migracions**, mai manualment:

| Taula | Camps principals |
|---|---|
| `users` | `id`, `name`, `email`, `password` |
| `categories` | `id`, `nom` |
| `tasks` | `id`, `nom`, `comentari`, `categoria_id` (FK), `user_id` (FK) |
| `personal_access_tokens` | Gestionada per Sanctum |

---

## Instal·lació

```bash
git clone <repo>
cd api-tasques
composer install
cp .env.example .env
php artisan key:generate
# Configura DB_DATABASE, DB_USERNAME, DB_PASSWORD al .env
php artisan migrate
php artisan serve
```
