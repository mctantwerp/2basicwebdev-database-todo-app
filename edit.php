<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';

// Bij de GET zit de id in de url, bij de POST in de hidden input.
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$todo = findTodo($pdo, $id);

if (!$todo) {
    http_response_code(404);
    exit('Deze todo bestaat niet');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');

    if ($title === '') {
        $error = 'Een todo zonder titel? Nope.';
    } else {
        updateTodo($pdo, $id, $title);
        redirect('index.php');
    }
}
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bewerk</title>
</head>
<body>
<h1>Bewerk</h1>

<?php if ($error !== ''): ?>
    <p><?= e($error) ?></p>
<?php endif; ?>

<form method="post" action="edit.php">
    <input type="hidden" name="id" value="<?= $todo['id'] ?>">
    <input name="title" value="<?= e($_POST['title'] ?? $todo['title']) ?>" required maxlength="255" aria-label="Titel">
    <button>Opslaan</button>
</form>

<a href="index.php">Terug</a>
</body>
</html>
