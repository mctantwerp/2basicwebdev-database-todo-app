<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/includes/functions.php';

use App\Database;
use App\TodoRepository;

onlyPost();

$todos = new TodoRepository(Database::connect());
$todos->toggle((int) ($_POST['id'] ?? 0));

redirect('index.php');
