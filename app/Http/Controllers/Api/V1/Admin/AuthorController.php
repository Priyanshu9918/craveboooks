<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\AuthorResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AuthorController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $authors = User::query()
            ->where('role', User::ROLE_AUTHOR)
            ->withCount('books')
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(15);

        return AuthorResource::collection($authors);
    }
}
