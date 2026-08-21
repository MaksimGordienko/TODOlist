<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/TaskStorage.php';

$storage = new TaskStorage(__DIR__ . '/../data/tasks.json');
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $storage->addTask($_POST['text'] ?? '');
        header('Location: index.php');
        exit;
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    }
}

$filter = $_GET['filter'] ?? 'all';
$tasks = $storage->loadAll();

if ($filter === 'active') {
    $tasks = array_filter($tasks, fn(Task $t): bool => !$t->done);
} elseif ($filter === 'done') {
    $tasks = array_filter($tasks, fn(Task $t): bool => $t->done);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>To-Do List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Список задач</h1>

<?php if ($error !== null): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="index.php">
    <input type="text" name="text" placeholder="Новая задача" required>
    <button type="submit">Добавить</button>
</form>

<nav class="filters">
    <a href="index.php?filter=all">Все</a>
    <a href="index.php?filter=active">Активные</a>
    <a href="index.php?filter=done">Выполненные</a>
</nav>

<ul class="task-list">
    <?php foreach ($tasks as $task): ?>
        <li class="<?= $task->done ? 'done' : '' ?>">
            <a href="toggle.php?id=<?= $task->id ?>">
                <?= $task->done ? '☑' : '☐' ?>
            </a>
            <span><?= htmlspecialchars($task->text) ?></span>
            <small><?= htmlspecialchars($task->createdAt) ?></small>
            <a href="delete.php?id=<?= $task->id ?>" class="delete">удалить</a>
        </li>
    <?php endforeach; ?>

    <?php if (empty($tasks)): ?>
        <li class="empty">Нет задач</li>
    <?php endif; ?>
</ul>
</body>
</html>
