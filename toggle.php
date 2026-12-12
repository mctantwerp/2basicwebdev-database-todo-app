<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/functions.php';

onlyPost();

toggleTodo($pdo, (int) ($_POST['id'] ?? 0));

redirect('index.php');
