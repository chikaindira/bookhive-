<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use App\Models\Membership;

class InitialDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@bookhive.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        // Create Petugas
        $petugas = User::create([
            'name' => 'Petugas Perpustakaan',
            'email' => 'petugas@bookhive.com',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas'
        ]);

        // Create Sample Anggota
        $anggota = User::create([
            'name' => 'John Doe',
            'email' => 'anggota@bookhive.com',
            'password' => Hash::make('anggota123'),
            'role' => 'anggota'
        ]);

        // Create membership for anggota
        Membership::create([
            'user_id' => $anggota->id,
            'valid_until' => now()->addYear(),
            'status' => 'active'
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Fiksi'],
            ['name' => 'Non-Fiksi'],
            ['name' => 'Teknologi'],
            ['name' => 'Sejarah'],
            ['name' => 'Sains'],
            ['name' => 'Biografi'],
            ['name' => 'Pendidikan'],
            ['name' => 'Agama']
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Sample Books
        $books = [
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'category_id' => 1, // Fiksi
                'stock' => 5,
                'description' => 'Novel tentang perjuangan anak-anak di Belitung dalam menempuh pendidikan.'
            ],
            [
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'category_id' => 1, // Fiksi
                'stock' => 3,
                'description' => 'Novel sejarah tentang kehidupan di masa kolonial Belanda.'
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'category_id' => 3, // Teknologi
                'stock' => 4,
                'description' => 'Panduan menulis kode yang bersih dan mudah dipelihara.'
            ],
            [
                'title' => 'Sejarah Indonesia Modern',
                'author' => 'M.C. Ricklefs',
                'category_id' => 4, // Sejarah
                'stock' => 2,
                'description' => 'Sejarah Indonesia dari masa kolonial hingga reformasi.'
            ],
            [
                'title' => 'Sapiens',
                'author' => 'Yuval Noah Harari',
                'category_id' => 2, // Non-Fiksi
                'stock' => 6,
                'description' => 'Sejarah singkat umat manusia dari zaman batu hingga era digital.'
            ],
            [
                'title' => 'Steve Jobs',
                'author' => 'Walter Isaacson',
                'category_id' => 6, // Biografi
                'stock' => 3,
                'description' => 'Biografi lengkap pendiri Apple Inc.'
            ],
            [
                'title' => 'Filosofi Teras',
                'author' => 'Henry Manampiring',
                'category_id' => 2, // Non-Fiksi
                'stock' => 4,
                'description' => 'Penerapan filosofi Stoikisme dalam kehidupan sehari-hari.'
            ],
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'category_id' => 7, // Pendidikan
                'stock' => 5,
                'description' => 'Panduan membangun kebiasaan baik dan menghilangkan kebiasaan buruk.'
            ]
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
