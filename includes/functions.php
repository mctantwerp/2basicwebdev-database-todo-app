<?php
// Helpers. De queries staan nu in src/TodoRepository.php.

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
