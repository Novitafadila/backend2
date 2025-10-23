<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('authors')->insert([
            ['name' => 'Tere Liye', 'biography' => 'Penulis novel terkenal Indonesia'],
            ['name' => 'Andrea Hirata', 'biography' => 'Penulis Laskar Pelangi'],
        ]);
    }
}

