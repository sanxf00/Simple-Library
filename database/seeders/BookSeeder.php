<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('books')->insert([
            [
                'title' => 'Dilan 1990',
                'author' => 'Pidi Baiq',
                'year' => 2014,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Dilan 1991',
                'author' => 'Pidi Baiq',
                'year' => 2015,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Milea',
                'author' => 'Pidi Baiq',
                'year' => 2016,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Ancika 1995',
                'author' => 'Pidi Baiq',
                'year' => 2021,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Introduction to Algorithms',
                'author' => 'Thomas H. Cormen',
                'year' => 2009,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
