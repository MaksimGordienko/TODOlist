<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/TaskStorage.php';

$storage = new TaskStorage(__DIR__ . '/../data/tasks.json');

$id = (int) ($_GET['id'] ?? 0);

try {
    $storage->toggleTask($id);
} catch (RuntimeException $e) {
    http_response_code(404);
    exit('Задача не найдена');
}

header('Location: index.php');
exit;
