<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            'Fiction', 'Science', 'History', 'Technology',
            'Philosophy', 'Biography', 'Children', 'Self-Development',
        ])->mapWithKeys(fn ($name) => [$name => Category::create([
            'name' => $name,
            'description' => "Books in the {$name} category.",
        ])]);

        // author => [nationality, category, [titles]]
        $catalog = [
            'George Orwell' => ['British', 'Fiction', ['1984', 'Animal Farm', 'Homage to Catalonia']],
            'Jane Austen' => ['British', 'Fiction', ['Pride and Prejudice', 'Emma', 'Sense and Sensibility']],
            'Isaac Asimov' => ['American', 'Fiction', ['Foundation', 'I, Robot', 'The Caves of Steel']],
            'Carl Sagan' => ['American', 'Science', ['Cosmos', 'Pale Blue Dot', 'The Demon-Haunted World']],
            'Yuval Noah Harari' => ['Israeli', 'History', ['Sapiens', 'Homo Deus', '21 Lessons for the 21st Century']],
            'Robert C. Martin' => ['American', 'Technology', ['Clean Code', 'Clean Architecture', 'The Clean Coder']],
            'Andrew Hunt' => ['American', 'Technology', ['The Pragmatic Programmer', 'Pragmatic Thinking and Learning']],
            'Naguib Mahfouz' => ['Egyptian', 'Fiction', ['Palace Walk', 'Midaq Alley', 'The Thief and the Dogs']],
            'Paulo Coelho' => ['Brazilian', 'Fiction', ['The Alchemist', 'Brida', 'Eleven Minutes']],
            'Plato' => ['Greek', 'Philosophy', ['The Republic', 'Apology', 'Symposium']],
            'Walter Isaacson' => ['American', 'Biography', ['Steve Jobs', 'Leonardo da Vinci', 'Einstein: His Life and Universe']],
            'Roald Dahl' => ['British', 'Children', ['Matilda', 'The BFG', 'Charlie and the Chocolate Factory']],
            'Stephen Hawking' => ['British', 'Science', ['A Brief History of Time', 'The Universe in a Nutshell']],
            'James Clear' => ['American', 'Self-Development', ['Atomic Habits']],
            'Stephen R. Covey' => ['American', 'Self-Development', ['The 7 Habits of Highly Effective People', 'First Things First']],
        ];

        $counter = 0;

        foreach ($catalog as $authorName => [$nationality, $category, $titles]) {
            $author = Author::create([
                'name' => $authorName,
                'nationality' => $nationality,
                'biography' => "{$authorName} is a {$nationality} author.",
            ]);

            foreach ($titles as $title) {
                $copies = 3 + ($counter % 4);

                $book = Book::create([
                    'title' => $title,
                    'isbn' => sprintf('978%010d', 1000000000 + $counter * 7919),
                    'category_id' => $categories[$category]->id,
                    'publisher' => ['Penguin', 'Oxford Press', 'HarperCollins', 'Pearson'][$counter % 4],
                    'published_year' => 1950 + ($counter * 3) % 74,
                    'total_copies' => $copies,
                    'available_copies' => $copies,
                    'description' => "{$title} by {$authorName}.",
                ]);
                $book->authors()->attach($author->id);

                $counter++;
            }
        }
    }
}
