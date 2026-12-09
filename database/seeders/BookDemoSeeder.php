<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first() ?? User::factory()->create(['name' => 'Admin', 'email' => 'admin@example.com']);

        if (BookCategory::count() === 0) {
            $categories = collect(['Fiction', 'Non-Fiction', 'Science', 'Technology', 'History', 'Philosophy', 'Art', 'Business'])
                ->map(fn ($name) => BookCategory::create(['name' => $name, 'status' => 'active']));
        } else {
            $categories = BookCategory::all();
        }

        $books = [
            [
                'title' => 'The Art of Clean Code',
                'short_description' => 'A practical guide to writing maintainable and elegant software.',
                'description' => '<p>In <strong>The Art of Clean Code</strong>, seasoned developer Maria Chen shares decades of wisdom on writing software that stands the test of time. From naming conventions to architectural patterns, this book covers it all.</p><p>Whether you are a junior developer or a seasoned architect, you will find actionable advice to improve your craft.</p>',
                'author_name' => 'Maria Chen',
                'publisher' => 'TechPress',
                'isbn' => '978-0-13-235088-4',
                'publication_year' => 2024,
                'page_count' => 342,
                'buy_link' => 'https://example.com/buy/clean-code',
                'status' => 'published',
                'featured' => true,
                'book_category_id' => $categories->where('name', 'Technology')->first()->id,
            ],
            [
                'title' => 'The Silent Revolution',
                'short_description' => 'How small changes in daily habits reshape society in profound ways.',
                'description' => '<p><em>The Silent Revolution</em> explores the subtle shifts in human behavior that collectively transform civilizations. Drawing on decades of sociological research, Dr. James Wright presents a compelling narrative about the power of incremental change.</p>',
                'author_name' => 'Dr. James Wright',
                'publisher' => 'Meridian Books',
                'isbn' => '978-0-14-312774-1',
                'publication_year' => 2023,
                'page_count' => 284,
                'buy_link' => 'https://example.com/buy/silent-revolution',
                'status' => 'published',
                'featured' => false,
                'book_category_id' => $categories->where('name', 'Non-Fiction')->first()->id,
            ],
            [
                'title' => 'Quantum Horizons',
                'short_description' => 'Exploring the frontiers of quantum computing and its implications for the future.',
                'description' => '<p>Quantum computing promises to revolutionize everything from cryptography to drug discovery. <strong>Quantum Horizons</strong> provides an accessible yet thorough introduction to this groundbreaking field.</p><p>Perfect for curious minds with a basic science background.</p>',
                'author_name' => 'Dr. Sarah Patel',
                'publisher' => 'Academic Press',
                'isbn' => '978-0-262-04425-1',
                'publication_year' => 2025,
                'page_count' => 418,
                'buy_link' => 'https://example.com/buy/quantum-horizons',
                'status' => 'published',
                'featured' => true,
                'book_category_id' => $categories->where('name', 'Science')->first()->id,
            ],
            [
                'title' => 'Echoes of the Ancients',
                'short_description' => 'Uncovering lost civilizations and their enduring legacies.',
                'description' => '<p>From the pyramids of Egypt to the temples of Angkor, <em>Echoes of the Ancients</em> takes readers on a breathtaking journey through humanity\'s greatest archaeological wonders.</p><p>Filled with stunning photography and insightful analysis, this book brings history to life.</p>',
                'author_name' => 'Thomas Ashford',
                'publisher' => 'Heritage Publishing',
                'isbn' => '978-0-500-05185-0',
                'publication_year' => 2022,
                'page_count' => 320,
                'buy_link' => 'https://example.com/buy/echoes-ancients',
                'status' => 'published',
                'featured' => false,
                'book_category_id' => $categories->where('name', 'History')->first()->id,
            ],
            [
                'title' => 'Designing Tomorrow',
                'short_description' => 'How design thinking is shaping the next generation of products and experiences.',
                'description' => '<p><strong>Designing Tomorrow</strong> is a masterclass in design thinking for the modern era. Author Lisa Kim walks through real-world case studies from leading companies that have transformed their industries through human-centered design.</p><p>A must-read for product managers, designers, and entrepreneurs.</p>',
                'author_name' => 'Lisa Kim',
                'publisher' => 'Creative Studio Press',
                'isbn' => '978-1-119-36642-9',
                'publication_year' => 2024,
                'page_count' => 256,
                'buy_link' => 'https://example.com/buy/designing-tomorrow',
                'status' => 'draft',
                'featured' => false,
                'book_category_id' => $categories->where('name', 'Art')->first()->id,
            ],
        ];

        foreach ($books as $data) {
            Book::create(array_merge($data, [
                'author_id' => $admin->id,
                'published_at' => $data['status'] === 'published' ? now() : null,
                'view_count' => fake()->numberBetween(100, 5000),
            ]));
        }

        $this->command->info('Created '.count($books).' demo books with categories.');
    }
}
