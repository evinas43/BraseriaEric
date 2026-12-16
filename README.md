# Braseria de l'Eric

Aplicació web de gestió d'un restaurant feta amb **Laravel 12** per al projecte final del mòdul 0613 (2n DAW).
Aquest lliurament correspon a l'**Sprint 2**: s'hi afegeixen la gestió de taules i torns i les reserves amb assignació automàtica de taula. Es mantenen totes les funcionalitats de l'**Sprint 1** (identitat del restaurant, usuaris i rols, i gestió de la carta).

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

## Funcionalitats (Sprint 2)

### Administració
- **Taules** (`/admin/tables`): crear, llistar, editar i eliminar. Cada taula té un nom únic (p. ex. `T01`), una capacitat mínima i una de màxima, una ubicació opcional i un estat (habilitada o deshabilitada).
  - Les **capacitats es fixen en crear la taula i no es poden modificar**: el formulari d'edició no les mostra i el controlador no les accepta encara que s'enviïn. Si cal una altra capacitat, es crea una taula nova.
  - El nom, la ubicació i l'estat sí que es poden modificar.
- **Torns** (`/admin/shifts`): crear, llistar, editar i eliminar. Cada torn té un nom opcional, una hora d'inici, una durada en minuts i un estat.
  - L'**hora d'inici i la durada no es poden modificar**: per canviar l'horari, es deshabilita el torn i se'n crea un de nou.
  - **Dos torns habilitats no es poden solapar**, ni el mateix dia ni entre dies seguits (un torn que passa de mitjanit compta per a l'endemà). Es comprova en crear un torn habilitat i en tornar a habilitar-ne un.
  - Els torns deshabilitats no es comproven i no admeten reserves noves.
- **Dia de tancament setmanal**: es configura a `config/restaurant.php` amb `closed_day` (numeració ISO: 1 = dilluns … 7 = diumenge). Ara és `1`, dilluns. Aquest dia no es pot **iniciar** cap reserva.

### Reserves (part pública)
- **Fer una reserva** (`/reserves/nova`): qualsevol persona, registrada o no, tria el dia, el torn i el nombre de comensals.
  - Un **visitant** ha d'escriure el nom, els cognoms, el correu i el telèfon.
  - Un **client identificat** no escriu res: les dades es copien del seu perfil i la reserva queda lligada al seu compte.
- L'aplicació comprova que la reserva és vàlida i **assigna automàticament la taula més adequada** (vegeu la secció següent). Si no n'hi ha cap de lliure, ho diu i no crea la reserva.
- **Confirmació** (`/reserves/{localitzador}`): mostra el **localitzador únic** de 8 caràcters, el dia, l'hora d'inici i de final, els comensals, la taula i les dades de contacte.
- **Les meves reserves** (`/les-meves-reserves`, només clients identificats): llista de les reserves del client, amb el localitzador, el dia, els comensals i l'estat.

## Lògica de disponibilitat i assignació automàtica

Tota la lògica és a **`app/Services/ReservationService.php`**. El controlador web (`BookingController`) només valida el formulari, hi afegeix les dades del perfil si el client ha iniciat sessió i crida `book()`. Així, quan hi hagi altres entrades de reserves, faran servir exactament les mateixes regles.

Passos que fa `book()`:

1. **Calcula l'interval real de la reserva** (`interval()`): uneix la data triada amb l'hora d'inici del torn i hi suma la durada. El resultat són dues dates completes, `starts_at` i `ends_at`. Un Sopar 2 del dia 24 a les 22:00 de 150 minuts va del 24 a les 22:00 al **25 a les 00:30**.
2. **Comprova la data i el torn** (`checkBookable()`). Si alguna regla falla, llança una `ValidationException` i el missatge surt al formulari:
   - el torn ha d'estar habilitat;
   - el dia d'**inici** no pot ser el dia de tancament (una reserva que comença diumenge i acaba dilluns és vàlida);
   - el torn no pot haver començat (l'inici ha de ser posterior a ara).
3. **Busca la millor taula** (`findBestTable()`), dins d'una transacció:
   - només taules **habilitades**;
   - on **hi cap el grup**: capacitat mínima ≤ comensals ≤ capacitat màxima;
   - ordenades per **capacitat màxima de menor a major** (i pel nom en cas d'empat), de manera que la primera lliure és la més ajustada. Un grup de 2 va a una taula de 2 abans que a una de 10;
   - de cada candidata es comprova si és lliure (`isTableFree()`) i es retorna la primera que ho és.
4. **Comprova si una taula és lliure** (`isTableFree()`): és lliure si **no** té cap reserva **confirmada** que se solapi amb l'interval. Dues reserves se solapen si `inici_A < final_B` i `inici_B < final_A`.
   - Es comparen **dates i hores completes**, no torns. Per això dues reserves de torns diferents que coincideixen en el temps també es detecten, i també les que passen de mitjanit.
   - Les desigualtats són estrictes: dues reserves que només **es toquen** (una acaba a les 22:00 i l'altra comença a les 22:00) són compatibles.
   - Les reserves cancel·lades o de clients no presentats no ocupen la taula.
5. **Crea la reserva** amb estat `confirmed`, la taula triada i un **localitzador únic** (`generateLocator()`: 8 caràcters a l'atzar en majúscules, repetint-ho mentre ja existeixi; la columna també és `unique` a la base de dades).
   - La reserva guarda una **còpia** del nom i les capacitats de la taula i del nom del torn. Així es pot mostrar encara que després s'esborri la taula o el torn: les claus foranes són `nullOnDelete()` i la reserva es conserva.

## Parts del codi que requereixen explicació

- **`Shift::overlapsWith()`** (`app/Models/Shift.php`): passa les hores a minuts des de mitjanit (13:00 → 780) i compara l'interval del torn amb el de l'altre torn tal com és, desplaçat un dia enrere (−1440) i un dia endavant (+1440). Sense aquests desplaçaments, un torn a les 00:00 no xocaria amb un Sopar 2 que acaba a les 00:30 de l'endemà.
- **`ShiftController::store()` i `update()`**: creen l'objecte amb `new Shift($data)` o `fill($data)` **sense desar-lo**, comproven el solapament amb `findOverlap()` i només desen si no hi ha conflicte. L'error es torna a mà amb `withErrors()`. `findOverlap()` exclou el mateix torn (`id != ...`) perquè en editar no "xoqui" amb si mateix.
- **`$request->boolean('enabled')`** (taules i torns): una casella sense marcar no s'envia al servidor. Sense aquesta línia, la base de dades posaria el valor per defecte (`true`) i no es podria deshabilitar res.
- **Camps que no es poden modificar** (capacitats de les taules, inici i durada dels torns): l'`update()` no els valida, i `validate()` només retorna els camps validats, així que mai arriben a la base de dades encara que algú els enviï modificant el formulari.
- **`lockForUpdate()`** a `findBestTable()`: bloqueja les taules candidates fins que acaba la transacció, perquè dues reserves fetes al mateix moment no s'emportin la mateixa taula.
- **`$start->copy()->addMinutes(...)`** a `interval()`: `addMinutes()` modifica l'objecte sobre el qual es crida. Sense `copy()`, l'inici també s'allargaria i inici i final serien iguals.
- **Ordre de les rutes** (`routes/web.php`): `/reserves/nova` va abans que `/reserves/{reservation:locator}`; si no, "nova" es prendria com un localitzador. `:locator` fa que Laravel busqui la reserva per aquesta columna en lloc de l'`id`.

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

Els seeders també creen:
- 6 categories (Entrants, Amanides, Carns a la brasa, Peix, Postres i Begudes) i els seus plats;
- 6 taules: T01 (1–2), T02 (2–4), T03 (2–4, **deshabilitada**), T04 (4–6), T05 (2–2, terrassa) i T06 (6–10, reservat);
- 3 torns: Dinar (13:00, 90 min), Sopar 1 (20:30, 90 min) i Sopar 2 (22:00, 150 min, acaba a les 00:30 de l'endemà);
- 4 reserves de prova: tres per al primer dia obert a partir de l'endemà de crear les dades (una del client de prova, una d'un visitant i una de 5 persones) i una de passada, de fa dos dies.

## Estructura principal

| Fitxer o carpeta | Contingut |
|---|---|
| `routes/web.php` | Totes les rutes, agrupades per públic, visitants, usuaris identificats i administració |
| `app/Http/Controllers/` | Controladors públics (`BookingController` per a les reserves), `Auth/` (registre i login) i `Admin/` (administració, amb `DiningTableController` i `ShiftController`) |
| `app/Http/Middleware/EnsureUserIsAdmin.php` | Middleware `admin` |
| `app/Services/ReservationService.php` | Totes les regles de les reserves: validació, disponibilitat, assignació de taula i localitzador |
| `app/Models/` | `User` (amb els rols), `Category`, `Dish`, `DiningTable`, `Shift` (amb `overlapsWith()`) i `Reservation` |
| `database/migrations/` | Taules `users`, `categories`, `dishes`, `dining_tables`, `shifts` i `reservations` |
| `database/seeders/` | `DatabaseSeeder` (usuaris), `MenuSeeder` (carta), `TablesAndShiftsSeeder` (taules i torns) i `ReservationSeeder` (reserves) |
| `resources/views/` | Vistes Blade |
| `config/restaurant.php` | Identitat del restaurant i dia de tancament (`closed_day`) |
| `public/css/app.css` | Estils (sense npm ni Vite) |

## Proves de funcionament realitzades

Les proves s'han fet amb el servidor engegat (`php artisan serve`) sobre una base de dades acabada de crear amb `php artisan migrate --seed`, i amb els usuaris de prova. Les de l'Sprint 1 s'han tornat a fer a l'Sprint 2 per comprovar que tot continua funcionant. **Totes han donat el resultat esperat.**

### Sprint 1

| Prova | Resultat esperat | Resultat obtingut |
|---|---|---|
| Obrir la pàgina d'inici | Es veuen el nom i les dades del restaurant | Correcte |
| Obrir la carta (`/carta`) | Es veuen els plats per categories, amb el preu en format `3,50 €` | Correcte |
| Registrar-se amb dues contrasenyes diferents | Es torna al formulari amb l'error i no es crea l'usuari | Correcte |
| Entrar a `/admin` o `/perfil` sense haver iniciat sessió | Redirigeix al login | Correcte |
| Iniciar sessió amb una contrasenya incorrecta | Missatge «El correu o la contrasenya no són correctes» | Correcte |
| Iniciar sessió com a client i obrir `/perfil` | Es veuen les dades del client | Correcte |
| Un client obre `/admin` o `/admin/dishes` | Error 403 (middleware `admin`) | Error 403 |
| Un usuari identificat obre `/login` | Redirigeix (middleware `guest`) | Correcte |
| Iniciar sessió com a administrador | Obre el tauler i totes les pàgines de categories, plats i clients (llistat, crear i editar) | Totes les pàgines responen 200 |
| L'administrador intenta editar un administrador des de «Clients» | Error 404 | Error 404 |
| Eliminar una categoria que té plats | Es rebutja amb el missatge «encara té plats» | Correcte |
| Tancar la sessió i tornar a `/admin` | Torna a demanar el login | Correcte |

### Sprint 2: taules i torns

| Prova | Resultat esperat | Resultat obtingut |
|---|---|---|
| L'administrador obre el llistat, el formulari de creació i el d'edició de taules i de torns | Totes les pàgines es veuen | Totes responen 200 |
| Un visitant obre `/admin/tables` | Redirigeix al login | Redirigeix al login |
| Crear una taula amb capacitat mínima 4 i màxima 2 | Error de validació i la taula no es crea | «The max capacity field must be greater than or equal to 4.»; no es crea |
| Crear la taula T07 (2–6) amb la casella «Habilitada» desmarcada | Es crea deshabilitada | Es crea deshabilitada |
| Editar T02 canviant la ubicació i enviant també capacitats noves (1–20) | Canvia la ubicació; la capacitat es queda 2–4 | Ubicació nova, capacitat 2–4 |
| Crear un torn habilitat a les 14:00 de 60 minuts | Error: se solapa amb el Dinar (13:00–14:30) | «Se solapa amb el torn Dinar · 13:00.» |
| Crear el mateix torn deshabilitat | Es crea | Es crea |
| Crear un torn habilitat a les 00:00 de 60 minuts | Error: xoca amb el Sopar 2 del dia anterior (22:00–00:30) | «Se solapa amb el torn Sopar 2 · 22:00.» |
| Crear un torn habilitat a les 16:00 de 60 minuts | Es crea | Es crea |
| Tornar a habilitar el torn de les 14:00, enviant també una hora i una durada noves | Error de solapament; el torn continua deshabilitat, a les 14:00 i de 60 minuts | «No es pot habilitar: se solapa amb el torn Dinar · 13:00.»; no canvia res |

### Sprint 2: reserves

Fetes per a un mateix dia obert (no dilluns), al Sopar 1 (20:30–22:00) si no s'indica el contrari, amb T07 deshabilitada.

| Prova | Resultat esperat | Resultat obtingut |
|---|---|---|
| Un visitant reserva per a 2 persones | Es confirma, amb localitzador, a la T01 (1–2), la més petita on hi caben | Confirmada a la T01 |
| Segona reserva de 2 persones al mateix torn | T05 (2–2): la T01 ja està ocupada | T05 |
| Tercera reserva de 2 persones al mateix torn | T02 (2–4) | T02 |
| Reserva de 3 persones amb la T02 ocupada | No es confirma: la T03 i la T07 estan deshabilitades i no s'assignen, i la T04 és de 4 a 6 | «No queda cap taula disponible per a aquest torn i aquest nombre de comensals.» |
| Reserva de 2 persones al Dinar del mateix dia | T01: les reserves del Sopar 1 no coincideixen amb el Dinar | T01 |
| Reserva de 8 persones al Sopar 2 (22:00–00:30) | T06 (6–10) | T06 |
| Reserva de 8 persones al Sopar 1 (20:30–22:00) | T06: les dues reserves només es toquen a les 22:00, i això és compatible | T06 |
| Disponibilitat de la T06 l'endemà de 00:00 a 00:30 i de 00:30 a 01:00 (crida a `isTableFree()`) | Ocupada / lliure: la reserva del Sopar 2 ocupa fins a les 00:30 de l'endemà | Ocupada / lliure |
| Reserva un dilluns (dia de tancament) | Error: el restaurant és tancat | «Aquest dia el restaurant està tancat.» |
| Reserva amb la data d'ahir | Error de validació de la data | «The date field must be a date after or equal to today.» |
| Reserva en un torn deshabilitat | Error: el torn no admet reserves | «Aquest torn no admet reserves.» |
| Reserva de 0 comensals | Error de validació | «The guests field must be at least 1.» |
| Un visitant reserva sense dades de contacte | Error: les dades són obligatòries | «The name field is required.» |
| El client de prova, identificat, reserva sense escriure cap dada | La reserva es fa amb les dades del perfil | «A nom de: Marc Client Prova (client@braseriaeric.test · 600000002)» |
| El client obre «Les meves reserves» | Hi surt la reserva que acaba de fer | Hi surt |
| Un visitant obre «Les meves reserves» | Redirigeix al login | Redirigeix al login |
| Obrir `/reserves/` amb un localitzador que no existeix | Error 404 | Error 404 |
| Comparar els localitzadors de totes les reserves | Tots diferents i de 8 caràcters | 11 reserves, 11 localitzadors diferents de 8 caràcters |

## Pendent i errors coneguts
- **L'administració de les reserves no està feta** (Sprint 3): l'administrador encara no pot consultar, cancel·lar, marcar com a no presentades ni reassignar reserves des de la web. Els estats `cancelled` i `no_show` ja existeixen al model i al servei, però no hi ha cap pantalla per canviar-los.
- **El client no pot cancel·lar ni modificar una reserva** des de la web; la pàgina de confirmació li indica que truqui al restaurant.
- **El dia de tancament només es pot canviar editant `config/restaurant.php`**, no des del panell d'administració. Si es canvia, cal actualitzar també el text de l'horari (`opening_hours`).
- **Eliminar una taula o un torn no comprova si té reserves futures.** La reserva es conserva (la clau forana queda a `NULL` i es manté la còpia del nom de la taula i del torn), però perd la taula assignada.
- **A la confirmació d'una reserva que passa de mitjanit**, l'hora de final surt sense indicar que és l'endemà (per exemple, «de 22:00 a 00:30»).
- **La carpeta de vistes de les taules es diu `resources/views/admin/Tables`**, amb majúscula, i el controlador demana `admin.tables`. A Windows funciona, però en un servidor Linux caldria canviar-la a `tables`.
- **Els missatges d'error de validació surten en anglès.** L'aplicació té `APP_LOCALE=en` i no s'ha instal·lat el paquet de traduccions al català. Els textos propis de l'aplicació sí que són en català.
- **Eliminar un client l'esborra definitivament.** Les seves reserves es conserven, sense lligam amb el compte (`user_id` queda a `NULL`), i mantenen les dades de contacte copiades.
- **Les llistes de l'administració no tenen paginació** ni cercador.
