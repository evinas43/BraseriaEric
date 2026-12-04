# Braseria de l'Eric

Aplicació web de gestió d'un restaurant feta amb **Laravel 12** per al projecte final del mòdul 0613 (2n DAW).
Aquest lliurament correspon a l'**Sprint 1**: identitat del restaurant, usuaris i rols, i gestió de la carta.

Totes les dades del restaurant i dels usuaris de prova són **fictícies**.

## Funcionalitats (Sprint 1)

### Part pública
- **Inici** (`/`): nom, tipologia, descripció, adreça, telèfon, correu i horari del restaurant. Aquestes dades es configuren a `config/restaurant.php`.
- **Carta** (`/carta`): plats agrupats per categoria, en l'ordre definit per l'administració. Només surten les categories que tenen plats. Cada plat mostra la descripció, el preu, els al·lèrgens i la foto (si en té).
- **Registre** (`/registre`): crea un compte de client amb nom, cognoms, correu, telèfon i contrasenya (mínim 8 caràcters).
- **Inici i tancament de sessió** (`/login`, `/logout`), amb l'opció de recordar la sessió.

### Clients identificats
- **Perfil** (`/perfil`): consultar i modificar les seves dades. Si es deixa la contrasenya buida, no es canvia.

### Administració (`/admin`, només el rol `admin`)
- **Tauler**: nombre de clients, categories i plats.
- **Categories**: crear, editar i eliminar. No es pot eliminar una categoria que encara té plats.
- **Plats**: crear, editar i eliminar, amb categoria, preu, al·lèrgens i foto opcional (màxim 2 MB).
- **Clients**: llistar, editar les seves dades i eliminar-los. Des d'aquí no es poden modificar comptes d'administrador.

L'accés a l'administració el controla el middleware `admin` (`app/Http/Middleware/EnsureUserIsAdmin.php`): si l'usuari no és administrador, retorna un error 403.

## Requisits
- PHP 8.2 o superior, amb les extensions `pdo_mysql`, `fileinfo`, `mbstring` i `openssl`
- Composer 2
- MySQL o MariaDB (per exemple, el de XAMPP)

## Instal·lació

```bash
# 1. Dependències de PHP (crea la carpeta vendor/)
composer install

# 2. Fitxer de configuració i clau de l'aplicació
copy .env.example .env
php artisan key:generate

# 3. Enllaç perquè les fotos dels plats siguin visibles des del navegador
php artisan storage:link
```

### Base de dades
Crea la base de dades (a phpMyAdmin o a `mysql`):

```sql
CREATE DATABASE restaurant_Eric CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Després tria **una** de les dues opcions:

- **Importar l'exportació inclosa** amb les dades de prova (`database/restaurant.sql`):
  ```bash
  mysql -u root restaurant_Eric -e "source database/restaurant.sql"
  ```
- **Crear les taules i les dades de prova amb Laravel**:
  ```bash
  php artisan migrate --seed
  ```

### Engegar el servidor
```bash
# Només en aquest ordinador
php artisan serve

# Accessible des d'altres equips de la xarxa (per exemple, campalans1)
php artisan serve --host=0.0.0.0 --port=8000
```

## Configuració (`.env`)

| Variable | Valor | Per a què serveix |
|---|---|---|
| `APP_NAME` | `"Braseria de l'Eric"` | Nom del restaurant (va entre cometes perquè té espais) |
| `APP_URL` | `http://localhost:8000` | Adreça base. A Isard, la IP de la xarxa campalans1 |
| `DB_CONNECTION` | `mysql` | Tipus de base de dades |
| `DB_HOST` / `DB_PORT` | `127.0.0.1` / `3306` | On és MySQL |
| `DB_DATABASE` | `restaurant_Eric` | Nom de la base de dades |
| `DB_USERNAME` / `DB_PASSWORD` | `root` / *(buit)* | Usuari de MySQL. Si `root` té contrasenya, posa-la aquí |

La resta de dades del restaurant (tipologia, adreça, telèfon, correu i horari) són a `config/restaurant.php`.

Si canvies el `.env` amb el servidor engegat, atura'l (Ctrl+C), executa `php artisan config:clear` i torna'l a engegar.

## Usuaris de prova

| Rol | Correu | Contrasenya |
|---|---|---|
| Administrador | `admin@braseriaeric.test` | `Admin1234` |
| Client | `client@braseriaeric.test` | `Client1234` |
| Client | `laia@braseriaeric.test` | `Client1234` |
| Client | `pau@braseriaeric.test` | `Client1234` |

Els seeders també creen 6 categories (Entrants, Amanides, Carns a la brasa, Peix, Postres i Begudes) i els seus plats.

## Estructura principal

| Fitxer o carpeta | Contingut |
|---|---|
| `routes/web.php` | Totes les rutes, agrupades per públic, visitants, usuaris identificats i administració |
| `app/Http/Controllers/` | Controladors públics, `Auth/` (registre i login) i `Admin/` (administració) |
| `app/Http/Middleware/EnsureUserIsAdmin.php` | Middleware `admin` |
| `app/Models/` | `User` (amb els rols), `Category` i `Dish` |
| `database/migrations/` | Taules `users`, `categories` i `dishes` |
| `database/seeders/` | `DatabaseSeeder` (usuaris) i `MenuSeeder` (carta) |
| `resources/views/` | Vistes Blade |
| `config/restaurant.php` | Identitat del restaurant |
| `public/css/app.css` | Estils (sense npm ni Vite) |

## Pendent i errors coneguts
- **Les reserves no estan fetes** (Sprint 2). El menú mostra «Reserves (properament)», que encara no és cap enllaç.
- **Els missatges d'error de validació surten en anglès.** L'aplicació té `APP_LOCALE=en` i no s'ha instal·lat el paquet de traduccions al català. Els textos propis de l'aplicació sí que són en català.
- **Eliminar un client l'esborra definitivament.** De moment no té dades associades. A l'Sprint 2 caldrà decidir què passa amb les seves reserves.
- **Les llistes de l'administració no tenen paginació** ni cercador.
