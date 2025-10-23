<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('books')->insert([
            ['title' => 'Laskar Pelangi', 'author_id' => 2, 'publisher_id' => 1, 'year_published' => 2005],
            ['title' => 'Hafalan Shalat Delisa', 'author_id' => 1, 'publisher_id' => 2, 'year_published' => 2008],
        ]);
    }
}

