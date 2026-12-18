<?php

declare(strict_types=1);

namespace App\Users;

use JsonException;

/**
 * Stores users in a JSON file: enough to prototype without a database.
 * The micro ORM of Orbel 0.2 replaces it when the project needs SQL.
 */
final readonly class UserRepository
{
    public function __construct(private string $file) {}

    public function find(int $id): ?User
    {
        $row = $this->rows()[$id] ?? null;

        return $row === null ? null : new User($id, $row['email'], $row['name']);
    }

    public function create(string $email, string $name): User
    {
        $rows = $this->rows();
        $id = $rows === [] ? 1 : max(array_keys($rows)) + 1;
        $rows[$id] = ['email' => $email, 'name' => $name];
        $this->save($rows);

        return new User($id, $email, $name);
    }

    public function delete(int $id): bool
    {
        $rows = $this->rows();
        if (!isset($rows[$id])) {
            return false;
        }

        unset($rows[$id]);
        $this->save($rows);

        return true;
    }

    /**
     * @return array<int, array{email: string, name: string}>
     *
     * @throws JsonException when the file is corrupted
     */
    private function rows(): array
    {
        if (!is_file($this->file)) {
            return [];
        }

        $decoded = json_decode((string) file_get_contents($this->file), true, 512, JSON_THROW_ON_ERROR);
        $rows = [];
        foreach (is_array($decoded) ? $decoded : [] as $id => $row) {
            if (is_array($row) && is_string($row['email'] ?? null) && is_string($row['name'] ?? null)) {
                $rows[(int) $id] = ['email' => $row['email'], 'name' => $row['name']];
            }
        }

        return $rows;
    }

    /**
     * @param array<int, array{email: string, name: string}> $rows
     */
    private function save(array $rows): void
    {
        if (!is_dir(dirname($this->file))) {
            mkdir(dirname($this->file), 0o775, true);
        }

        file_put_contents($this->file, json_encode($rows, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT), LOCK_EX);
    }
}
