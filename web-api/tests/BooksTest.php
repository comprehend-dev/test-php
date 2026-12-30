<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase;

class BooksTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        @unlink(env('BOOKS_FILE'));
    }

    public function test_created_book_is_listed(): void
    {
        $this->postJson('/books', ['title' => 'Dune', 'author' => 'Frank Herbert'])->assertCreated();

        $this->getJson('/books')->assertOk()->assertJsonPath('0.title', 'Dune');
    }

    public function test_book_needs_an_author(): void
    {
        $this->postJson('/books', ['title' => 'Dune'])->assertUnprocessable();
    }

    public function test_unknown_book_is_not_found(): void
    {
        $this->getJson('/books/42')->assertNotFound();
    }
}
