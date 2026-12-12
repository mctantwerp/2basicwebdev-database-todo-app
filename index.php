<?php
session_start();

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/includes/functions.php';

use App\Database;
use App\TodoRepository;

$todos = new TodoRepository(Database::connect());
$error = pull('error');
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Todo</title>
</head>
<body>
<h1>Todo</h1>

<?php if ($error): ?>
    <p><?= e($error) ?></p>
<?php endif; ?>

<form method="post" action="add.php">
    <input name="title" required maxlength="255" aria-label="Nieuwe todo">
    <button>Toevoegen</button>
</form>

<ul>
    <?php foreach ($todos->all() as $todo): ?>
        <li>
            <form method="post" action="toggle.php">
                <input type="hidden" name="id" value="<?= $todo->id ?>">
                <button><?= $todo->done ? 'Toch niet' : 'Klaar' ?></button>
            </form>

            <?php if ($todo->done): ?>
                <s><?= e($todo->title) ?></s>
            <?php else: ?>
                <?= e($todo->title) ?>
            <?php endif; ?>

            <a href="edit.php?id=<?= $todo->id ?>">Bewerk</a>

            <form method="post" action="delete.php">
                <input type="hidden" name="id" value="<?= $todo->id ?>">
                <button>Verwijder</button>
            </form>
        </li>
    <?php endforeach; ?>
</ul>
</body>
</html>
