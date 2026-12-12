<?php
// Alle SQL van de app staat in dit bestand: één functie per query.

function getTodos(PDO $pdo): array
{
    return $pdo->query('SELECT * FROM todos ORDER BY done, id DESC')->fetchAll();
}

function findTodo(PDO $pdo, int $id): array|false
{
    $statement = $pdo->prepare('SELECT * FROM todos WHERE id = :id');
    $statement->execute(['id' => $id]);

    return $statement->fetch();
}

function addTodo(PDO $pdo, string $title): void
{
    $statement = $pdo->prepare('INSERT INTO todos (title) VALUES (:title)');
    $statement->execute(['title' => $title]);
}

function updateTodo(PDO $pdo, int $id, string $title): void
{
    $statement = $pdo->prepare('UPDATE todos SET title = :title WHERE id = :id');
    $statement->execute(['title' => $title, 'id' => $id]);
}

function toggleTodo(PDO $pdo, int $id): void
{
    $statement = $pdo->prepare('UPDATE todos SET done = NOT done WHERE id = :id');
    $statement->execute(['id' => $id]);
}

function deleteTodo(PDO $pdo, int $id): void
{
    $statement = $pdo->prepare('DELETE FROM todos WHERE id = :id');
    $statement->execute(['id' => $id]);
}

// Helpers

function e(string $value): string
{
    return htmlspecialchars($value);
}

function redirect(string $url): void
{
    header("Location: {$url}");
    exit;
}

function onlyPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Alleen via een formulier');
    }
}

function pull(string $key, mixed $default = null): mixed
{
    $value = $_SESSION[$key] ?? $default;
    unset($_SESSION[$key]);

    return $value;
}
