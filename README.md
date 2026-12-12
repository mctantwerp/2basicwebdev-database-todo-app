# Database todo app

Dit is de branch `oop`: dezelfde todo-app als op `main`, omgezet naar OOP in Les 11 (OOP in PHP). De app doet exact hetzelfde, alleen staat de code anders. Wat er veranderde, staat onder [OOP](#oop). De rest van deze README beschrijft de opdrachten van Les 10.

Deze branch is de oplossing. Zet je eigen app eerst zelf om, op een branch `oop` in je eigen repo, en kijk hier pas als je vastzit of klaar bent.

## Klaarzetten

1. Maak in je Herd-map een map `todo-app`, doe `git init` en zet hem op GitHub. Commit na elke stap.
2. Start MySQL in DBngin en verbind met TablePlus.
3. Maak een database `todo_app` en importeer [`todos.sql`](todos.sql). Daar zitten al een paar todo's in, met `"`, `&` en `<b>` in de titel. Zie je die tags vet in je browser, dan vergat je te escapen.
4. Draai `composer install` in de map. Dat maakt `vendor/` met de autoloader.
5. Open `todo-app.test`.

De connectie: `mysql:host=127.0.0.1;dbname=todo_app;charset=utf8mb4`, gebruiker `root`, geen wachtwoord.

## TODO V1

Een overzicht, toevoegen en verwijderen.

- Toon alle todo's, met `htmlspecialchars`.
- Een formulier om een todo toe te voegen. Een lege titel (ook alleen spaties) komt niet in de database. Na het opslaan een redirect (Post/Redirect/Get).
- Een knop per todo om hem te verwijderen, via een formulier met `method="post"`. Nooit via een link: een GET mag niets veranderen.

**Klaar als** je todo's toevoegt en verwijdert, F5 na het toevoegen geen dubbele todo maakt, en `delete.php` in je adresbalk niets verwijdert.

## TODO V2

Afvinken en bewerken.

- Een knop per todo om hem af te vinken, en terug (`UPDATE todos SET done = NOT done`).
- Een link Bewerk naar `edit.php?id=...`.
- Het formulier is vooraf ingevuld, met de id in een hidden input.
- Bestaat de todo niet, dan krijg je een 404. Bij de GET en bij de POST.
- Een lege titel geeft een fout, en wat je typte blijft in het veld staan.

**Klaar als** je elke todo kan afvinken en bewerken, `edit.php?id=999` een 404 geeft, en je nergens een warning ziet.

## Do better

Je app doet nog exact hetzelfde, maar de code staat beter.

- `includes/db.php` met de connectie. Elk bestand haalt hem binnen met `require __DIR__ . '/includes/db.php';`.
- `includes/functions.php` met een functie per query: `getTodos()`, `findTodo()`, `addTodo()`, `updateTodo()`, `toggleTodo()` en `deleteTodo()`. Elke functie krijgt `$pdo` als eerste parameter.
- Daarnaast `e()` (een korte `htmlspecialchars`) en `redirect()`.
- Eén bestand per actie (zoals hier), of één bestand dat met een hidden `action` beslist wat er gebeurt. Kies er één.
- Geen SQL meer buiten `functions.php`. Bovenaan elk bestand de PHP, onderaan de HTML.

**Klaar als** zoeken op `new PDO` in je project nog maar één bestand vindt. Dit is je vertrekpunt voor de les over OOP.

## Wat staat waar

| Bestand | Wat het doet |
| --- | --- |
| `index.php` | Het overzicht en het formulier om toe te voegen |
| `add.php` | `$todos->add()`, alleen via POST |
| `edit.php` | `$todos->find()` (404 als hij niet bestaat), het formulier, en `$todos->update()` |
| `toggle.php` | `$todos->toggle()`, alleen via POST |
| `delete.php` | `$todos->delete()`, alleen via POST. Een GET krijgt een 405 |
| `src/Database.php` | De connectie met PDO, als `Database::connect()` |
| `src/Todo.php` | Eén todo: `id` (readonly), `title` en `done` |
| `src/TodoRepository.php` | Alle queries, één method per query |
| `includes/functions.php` | Alleen nog de helpers: `e()`, `redirect()`, `onlyPost()` en `pull()` |
| `composer.json` | De autoloader: `App\` wijst naar `src/` |
| `todos.sql` | De tabel en een paar todo's om mee te starten |

De foutmelding bij een lege todo op `index.php` gaat via de sessie, met `pull()` uit Les 8: `add.php` zet de fout in `$_SESSION`, doet een redirect, en `index.php` leest hem één keer.

## OOP

Wat er veranderde tegenover `main`:

- `composer.json` met PSR-4: de namespace `App\` wijst naar `src/`. Elke pagina begint met `require __DIR__ . '/vendor/autoload.php';` en `use App\...`. `vendor/` staat in `.gitignore`, dus na een clone eerst `composer install`.
- `includes/db.php` is weg. De connectie zit in `Database::connect()`, een static method, met dezelfde DSN en dezelfde try/catch.
- `Todo` is één todo als object. Je schrijft `$todo->title` in plaats van `$todo['title']`, en je editor vult het aan.
- De functies uit `functions.php` zijn methods van `TodoRepository` geworden, zonder `$pdo` als parameter. De repository krijgt zijn `PDO` één keer, in de constructor: `new TodoRepository(Database::connect())`. `getTodos()` heet nu `all()`, `findTodo()` heet `find()` en geeft een `Todo` of `null`, enzovoort.
- Buiten `src/` staat geen SQL meer.

Wat je ervan vindt (handiger of niet, en waarom), schrijf je in je eigen README. Dat hoort bij de opdracht.
