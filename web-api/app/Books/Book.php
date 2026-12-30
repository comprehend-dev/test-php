<?php

namespace App\Books;

use JsonSerializable;

final readonly class Book implements JsonSerializable
{
    public function __construct(
        public int $id,
        public string $title,
        public string $author,
    ) {
    }

    public function jsonSerialize(): array
    {
        return ['id' => $this->id, 'title' => $this->title, 'author' => $this->author];
    }
}
