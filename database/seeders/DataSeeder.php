<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Data;

class DataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 100; $i++) {
            Data::create([
                'title' => 'タイトルtest' . $i,
                'category' => ['カテゴリ１', 'カテゴリ２', 'カテゴリ３'][array_rand(['カテゴリ１', 'カテゴリ２', 'カテゴリ３'])],
                'content' => 'テスト本文' . $i,
            ]);
        }
    }
}

