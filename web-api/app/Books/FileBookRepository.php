<?php

namespace App\Books;

/** Keeps books in a JSON file, so the application needs no database. */
final class FileBookRepository implements BookRepository
{
    public function __construct(private readonly string $path)
    {
    }

    public function all(): array
    {
        return array_values(array_map(self::book(...), $this->load()));
    }

    public function find(int $id): ?Book
    {
        $row = $this->load()[$id] ?? null;

        return $row === null ? null : self::book($row);
    }

    public function add(string $title, string $author): Book
    {
        $rows = $this->load();
        $book = new Book(($rows === [] ? 0 : max(array_keys($rows))) + 1, $title, $author);
        $rows[$book->id] = $book->jsonSerialize();
        file_put_contents($this->path, json_encode($rows, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT), LOCK_EX);

        return $book;
    }

    /** @return array<int, array{id: int, title: string, author: string}> */
    private function load(): array
    {
        if (!is_file($this->path)) {
            return [];
        }

        $rows = json_decode(file_get_contents($this->path), true, flags: JSON_THROW_ON_ERROR);

        return array_column($rows, null, 'id');
    }

    private static function book(array $row): Book
    {
        return new Book($row['id'], $row['title'], $row['author']);
    }
}
