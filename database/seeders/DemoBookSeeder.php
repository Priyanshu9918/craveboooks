<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoBookSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $author = User::updateOrCreate(
            ['email' => config('cravebooks.demo_author.email')],
            [
                'name' => config('cravebooks.demo_author.name'),
                'password' => Hash::make(config('cravebooks.demo_author.password')),
                'role' => User::ROLE_AUTHOR,
            ],
        );

        $books = [
            [
                'title' => 'A Map of Quiet Things',
                'description' => 'After a family archive resurfaces in a seaside town, a cartographer begins tracing the small choices that brought three generations home. A tender literary novel about memory, belonging and the places we carry with us.',
                'cover_path' => 'covers/map-of-quiet.svg',
                'price' => 3.49,
            ],
            [
                'title' => 'The Last Orchard',
                'description' => 'On the edge of a changing city, an old orchard becomes the unlikely meeting place for two neighbours who have spent years avoiding the same question. A warm story of friendship, inheritance and new beginnings.',
                'cover_path' => 'covers/last-orchard.svg',
                'price' => 4.25,
            ],
            [
                'title' => 'Letters from the Monsoon',
                'description' => 'A box of unsent letters arrives with the first rains. Each one opens a door into a life the reader thought she understood, leading her through a season of rediscovery and unexpected courage.',
                'cover_path' => 'covers/monsoon-letters.svg',
                'price' => 2.99,
            ],
        ];

        foreach ($books as $book) {
            $sampleBook = Book::withTrashed()->updateOrCreate(
                ['author_id' => $author->id, 'title' => $book['title']],
                $book,
            );

            $sampleBook->restore();
        }
    }
}
