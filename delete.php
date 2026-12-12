<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';

onlyPost();

deleteTodo($pdo, (int) ($_POST['id'] ?? 0));

redirect('index.php');
