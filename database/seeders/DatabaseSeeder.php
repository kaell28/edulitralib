<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin Edulitra',
            'nik' => '9876543210987654',
            'email' => 'admin@edulitra.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '081122334455',
            'address' => 'Jl. Admin No. 1, Jakarta Pusat',
            'email_verified_at' => now(),
        ]);

        // Create Regular User
        User::create([
            'name' => 'User Edulitra',
            'nik' => '1234567890123456',
            'email' => 'user@edulitra.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'phone' => '081234567890',
            'address' => 'Jl. Contoh No. 123, Jakarta',
            'email_verified_at' => now(),
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Fiction', 'slug' => 'fiction'],
            ['name' => 'Non-Fiction', 'slug' => 'non-fiction'],
            ['name' => 'Science', 'slug' => 'science'],
            ['name' => 'Technology', 'slug' => 'technology'],
            ['name' => 'History', 'slug' => 'history'],
            ['name' => 'Biography', 'slug' => 'biography'],
            ['name' => 'Education', 'slug' => 'education'],
            ['name' => 'Children', 'slug' => 'children'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Sample Books
        $books = [
            [
                'category_id' => 1,
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'publisher' => 'Bentang Pustaka',
                'year' => 2005,
                'isbn' => '9789793062792',
                'description' => 'Novel yang mengisahkan tentang perjuangan anak-anak di Belitung untuk mendapatkan pendidikan.',
                'stock' => 5,
                'is_recommended' => true,
            ],
            [
                'category_id' => 1,
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'publisher' => 'Hasta Mitra',
                'year' => 1980,
                'isbn' => '9789799731231',
                'description' => 'Novel pertama dari Tetralogi Buru yang mengisahkan kehidupan di masa kolonial Belanda.',
                'stock' => 3,
                'is_recommended' => true,
            ],
            [
                'category_id' => 2,
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'publisher' => 'Gramedia Pustaka Utama',
                'year' => 2018,
                'isbn' => '9786020630790',
                'description' => 'Buku tentang cara membangun kebiasaan baik dan menghilangkan kebiasaan buruk.',
                'stock' => 7,
                'is_recommended' => true,
            ],
            [
                'category_id' => 3,
                'title' => 'Sapiens: A Brief History of Humankind',
                'author' => 'Yuval Noah Harari',
                'publisher' => 'Kepustakaan Populer Gramedia',
                'year' => 2011,
                'isbn' => '9786024241018',
                'description' => 'Buku yang membahas sejarah umat manusia dari zaman batu hingga modern.',
                'stock' => 4,
                'is_recommended' => true,
            ],
            [
                'category_id' => 4,
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'publisher' => 'Prentice Hall',
                'year' => 2008,
                'isbn' => '9780132350884',
                'description' => 'Buku tentang cara menulis kode yang bersih dan mudah dipelihara.',
                'stock' => 6,
                'is_recommended' => true,
            ],
            [
                'category_id' => 5,
                'title' => 'Sejarah Indonesia Modern',
                'author' => 'M.C. Ricklefs',
                'publisher' => 'Serambi',
                'year' => 2005,
                'isbn' => '9789791712903',
                'description' => 'Buku yang membahas sejarah Indonesia dari masa pra-sejarah hingga era reformasi.',
                'stock' => 2,
                'is_recommended' => false,
            ],
            [
                'category_id' => 6,
                'title' => 'Steve Jobs',
                'author' => 'Walter Isaacson',
                'publisher' => 'Gramedia Pustaka Utama',
                'year' => 2011,
                'isbn' => '9786020327634',
                'description' => 'Biografi resmi Steve Jobs, pendiri Apple Inc.',
                'stock' => 3,
                'is_recommended' => false,
            ],
            [
                'category_id' => 7,
                'title' => 'Matematika untuk SMA Kelas X',
                'author' => 'Departemen Pendidikan Nasional',
                'publisher' => 'Erlangga',
                'year' => 2020,
                'isbn' => '9786021234567',
                'description' => 'Buku pelajaran matematika untuk siswa SMA kelas X.',
                'stock' => 10,
                'is_recommended' => false,
            ],
            [
                'category_id' => 8,
                'title' => 'Petualangan Si Kancil',
                'author' => 'Achmad Munif',
                'publisher' => 'Mizan',
                'year' => 2015,
                'isbn' => '9786021234568',
                'description' => 'Kumpulan cerita rakyat tentang kancil yang cerdik.',
                'stock' => 8,
                'is_recommended' => false,
            ],
            [
                'category_id' => 1,
                'title' => 'Perahu Kertas',
                'author' => 'Dee Lestari',
                'publisher' => 'Bentang Pustaka',
                'year' => 2009,
                'isbn' => '9786028864111',
                'description' => 'Novel tentang perjalanan cinta dan pencarian jati diri.',
                'stock' => 4,
                'is_recommended' => false,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
