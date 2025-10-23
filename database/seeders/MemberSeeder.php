<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('members')->insert([
            ['name' => 'Andi', 'email' => 'andi@gmail.com', 'phone' => '081234567890'],
            ['name' => 'Budi', 'email' => 'budi@gmail.com', 'phone' => '081234567891'],
        ]);
    }
}

