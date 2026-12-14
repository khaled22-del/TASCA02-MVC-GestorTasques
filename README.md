# TASCA-02 · Gestor de Tasques (MVC en PHP)

Aplicacio web amb el patro Model-Vista-Controlador en PHP natiu (sense frameworks),
amb CRUD complet sobre una taula `tasques` en MySQL.

## Requisits

- PHP 8.1 o superior, amb l'extensio `pdo_mysql` activada.
- Servidor Apache amb `mod_rewrite` actiu (fa servir `.htaccess`).
- MySQL o MariaDB.

## Instal·lacio

1. Crea la base de dades important el fitxer `database.sql`:
   ```
   mysql -u root -p < database.sql
   ```
2. Si el teu usuari o contrasenya de MySQL no son `root` / (buit), edita'ls a
   `config/Database.php` (constants `USER` i `PASS`).
3. Copia tota la carpeta del projecte dins la teva carpeta de `htdocs` (XAMPP)
   o equivalent, a qualsevol subcarpeta: el `Router` calcula sol la carpeta
   on esta instal·lada l'aplicacio a partir de `SCRIPT_NAME`, no cal tocar res.
4. Accedeix-hi amb el navegador, per exemple `http://localhost/gestor-tasques/`.

## Estructura (MVC)

- **Model** (`models/Tasca.php`): tota la logica de dades (`getAll`, `find`,
  `create`, `update`, `delete`), sempre amb sentencies preparades de PDO.
- **Vistes** (`views/`): plantilles PHP pures, organitzades per seccio
  (`home/`, `tasques/`) mes un layout compartit (`layouts/header.php` i
  `layouts/footer.php`).
- **Controladors** (`controllers/`): `HomeController` per la pagina principal
  i `TaskController` amb les 4 operacions CRUD.
- **Router** (`Router.php`): sistema de routing propi, amb suport per a
  segments dinamics (`{id}`), calcul automatic del basePath i gestio de 404.
- **Helpers** (`helpers/`): `Validator` (validacio de `nom` i `id`) i
  `FlashMessages` (notificacions d'un sol us amb estil Bootstrap).
- **Connexio** (`config/Database.php`): Singleton sobre PDO.

## Rutes

| Metode | Ruta                      | Accio                        |
|--------|---------------------------|-------------------------------|
| GET    | `/`                       | Pagina principal               |
| GET    | `/tasques`                | Llistat de tasques             |
| GET    | `/tasques/create`         | Formulari de creacio           |
| POST   | `/tasques`                | Processar creacio               |
| GET    | `/tasques/{id}/edit`      | Formulari d'edicio              |
| POST   | `/tasques/{id}`           | Processar actualitzacio         |
| POST   | `/tasques/{id}/delete`    | Eliminar tasca                  |

## Decisions de disseny

- **Sense Composer ni namespaces**: l'estructura de carpetes (`config/`,
  `controllers/`, `models/`...) es carrega amb `require` manuals des de
  `index.php`, en l'ordre correcte de dependencies (helpers i model abans
  que els controladors que els fan servir).
- **Router amb coincidencia per ordre de registre**: les rutes es
  comproven en l'ordre en que es registren a `index.php`. Per aixo les
  rutes fixes (`/tasques/create`) es registren sempre abans que les
  dinamiques (`/tasques/{id}/edit`), evitant que un segment dinamic
  "s'empassi" per error una ruta fixa.
- **Validacio + "old input"**: quan un formulari falla la validacio, el
  controlador guarda el missatge d'error i el valor escrit a la sessio
  abans de fer el `redirect` (`$_SESSION['form_errors']` /
  `$_SESSION['form_old']`), perque el `redirect` (GET) no pot portar el
  `POST` original. La vista del formulari els llegeix i els esborra en el
  mateix cop.
- **FlashMessages separat de la validacio**: els missatges flash son per
  feedback general (crear/editar/eliminar correctament, o un resum de
  l'error), mentre que `form_errors`/`form_old` son especifics per
  reomplir el formulari amb el valor exacte que l'usuari havia escrit.

## Video de demostracio

https://youtu.be/U3Jcc7GXecI
