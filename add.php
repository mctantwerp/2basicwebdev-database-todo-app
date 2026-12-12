<?php
session_start();

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/includes/functions.php';

use App\Database;
use App\TodoRepository;

onlyPost();

$title = trim($_POST['title'] ?? '');

if ($title === '') {
    $_SESSION['error'] = 'Een todo zonder titel? Nope.';
} else {
    $todos = new TodoRepository(Database::connect());
    $todos->add($title);
}

redirect('index.php');
