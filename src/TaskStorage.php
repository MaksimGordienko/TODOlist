<?php

declare(strict_types=1);

require_once __DIR__ . '/Task.php';

final class TaskStorage
{
    public function __construct(private readonly string $filePath)
    {
    }

    /**
     * @return Task[]
     */
    public function loadAll(): array
    {
        $json = file_get_contents($this->filePath);

        if ($json === false) {
            throw new RuntimeException("Не удалось прочитать файл: {$this->filePath}");
        }

        $rawTasks = json_decode($json, true);

        if (!is_array($rawTasks)) {
            return [];
        }

        return array_map(
            fn(array $rawTask): Task => Task::fromArray($rawTask),
            $rawTasks
        );
    }

    /**
     * @param Task[] $tasks
     */
    private function save(array $tasks): void
    {
        $rawTasks = array_map(fn(Task $task): array => $task->toArray(), $tasks);

        $json = json_encode(
            $rawTasks,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );

        $result = file_put_contents($this->filePath, $json, LOCK_EX);

        if ($result === false) {
            throw new RuntimeException("Не удалось записать файл: {$this->filePath}");
        }
    }

    public function addTask(string $text): void
    {
        $text = trim($text);

        if ($text === '') {
            throw new InvalidArgumentException('Текст задачи не может быть пустым');
        }

        $tasks = $this->loadAll();

        $existingIds = array_map(fn(Task $task): int => $task->id, $tasks);
        $newId = empty($existingIds) ? 1 : max($existingIds) + 1;

        $tasks[] = new Task(
            id: $newId,
            text: $text,
            done: false,
            createdAt: date('Y-m-d H:i:s'),
        );

        $this->save($tasks);
    }

    public function toggleTask(int $id): void
    {
        $tasks = $this->loadAll();
        $found = false;

        foreach ($tasks as $index => $task) {
            if ($task->id === $id) {
                $tasks[$index] = new Task(
                    id: $task->id,
                    text: $task->text,
                    done: !$task->done,
                    createdAt: $task->createdAt,
                );
                $found = true;
                break;
            }
        }

        if (!$found) {
            throw new RuntimeException("Задача с id={$id} не найдена");
        }

        $this->save($tasks);
    }

    public function deleteTask(int $id): void
    {
        $tasks = $this->loadAll();

        $filtered = array_values(
            array_filter($tasks, fn(Task $task): bool => $task->id !== $id)
        );

        if (count($filtered) === count($tasks)) {
            throw new RuntimeException("Задача с id={$id} не найдена");
        }

        $this->save($filtered);
    }
}
