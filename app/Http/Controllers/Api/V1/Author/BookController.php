<?php

namespace App\Http\Controllers\Api\V1\Author;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $books = $request->user()
            ->books()
            ->latest('created_at')
            ->latest('id')
            ->paginate(10);

        return BookResource::collection($books);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookRequest $request): JsonResponse
    {
        $attributes = $request->safe()->except(['cover']);
        $attributes['cover_path'] = $request->file('cover')->store('covers/books', 'public');
        $book = $request->user()->books()->create($attributes)->load('author:id,name');

        return BookResource::make($book)->response()->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book): BookResource
    {
        $this->authorize('view', $book);

        return BookResource::make($book->load('author:id,name'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookRequest $request, Book $book): BookResource
    {
        $attributes = $request->safe()->except(['cover']);

        if ($request->hasFile('cover')) {
            $oldCover = $book->cover_path;
            $attributes['cover_path'] = $request->file('cover')->store('covers/books', 'public');
            $book->update($attributes);

            if ($oldCover) {
                Storage::disk('public')->delete($oldCover);
            }
        } else {
            $book->update($attributes);
        }

        return BookResource::make($book->load('author:id,name'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book): JsonResponse
    {
        $this->authorize('delete', $book);
        $book->delete();

        return response()->json(null, 204);
    }
}
