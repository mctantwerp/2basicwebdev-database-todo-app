<?php

namespace App;

use PDO;

// Alle SQL van de app staat in deze class: één method per query.
class TodoRepository
{
    public function __construct(private PDO $pdo) {}

    /** @return Todo[] */
    public function all(): array
    {
        $todos = [];
        foreach ($this->pdo->query('SELECT * FROM todos ORDER BY done, id DESC') as $row) {
            $todos[] = $this->toTodo($row);
        }
        return $todos;
    }

    public function find(int $id): ?Todo
    {
        $statement = $this->pdo->prepare('SELECT * FROM todos WHERE id = :id');
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        return $row === false ? null : $this->toTodo($row);
    }

    public function add(string $title): void
    {
        $this->pdo->prepare('INSERT INTO todos (title) VALUES (:title)')->execute(['title' => $title]);
    }

    public function update(int $id, string $title): void
    {
        $statement = $this->pdo->prepare('UPDATE todos SET title = :title WHERE id = :id');
        $statement->execute(['title' => $title, 'id' => $id]);
    }

    public function toggle(int $id): void
    {
        $this->pdo->prepare('UPDATE todos SET done = NOT done WHERE id = :id')->execute(['id' => $id]);
    }

    public function delete(int $id): void
    {
        $this->pdo->prepare('DELETE FROM todos WHERE id = :id')->execute(['id' => $id]);
    }

    private function toTodo(array $row): Todo
    {
        return new Todo($row['id'], $row['title'], (bool) $row['done']);
    }
}
