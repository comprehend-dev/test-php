<?php

namespace App\Books;

interface BookRepository
{
    /** @return list<Book> */
    public function all(): array;

    public function find(int $id): ?Book;

    public function add(string $title, string $author): Book;
}
