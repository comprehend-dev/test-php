<?php

namespace App\Http\Controllers;

use App\Books\BookRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController
{
    public function __construct(private readonly BookRepository $books)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json($this->books->all());
    }

    public function show(int $id): JsonResponse
    {
        $book = $this->books->find($id);

        return $book === null
            ? response()->json(['error' => 'not found'], 404)
            : response()->json($book);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:200'],
        ]);

        return response()->json($this->books->add($data['title'], $data['author']), 201);
    }
}
