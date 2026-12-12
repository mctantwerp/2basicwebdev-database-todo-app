<?php
session_start();

require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';

onlyPost();

$title = trim($_POST['title'] ?? '');

if ($title === '') {
    $_SESSION['error'] = 'Een todo zonder titel? Nope.';
} else {
    addTodo($pdo, $title);
}

redirect('index.php');
