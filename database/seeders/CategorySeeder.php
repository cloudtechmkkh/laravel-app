<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('primary_categories')->insert([
            [
                'name' => 'キッズファッション',
                'sort_order' => 1
            ],
            [
                'name' => '出産祝い',
                'sort_order' => 2
            ],
            [
                'name' => 'マタニティ用品',
                'sort_order' => 3
            ],
        ]);

        DB::table('secondary_categories')->insert([
            [
                'name' => 'トップス',
                'sort_order' => 1,
                'primary_category_id' => 1
            ],
            [
                'name' => 'ボトムス',
                'sort_order' => 2,
                'primary_category_id' => 1
            ],
            [
                'name' => 'おくるみ',
                'sort_order' => 3,
                'primary_category_id' => 1
            ],
            [
                'name' => 'ギフトセット',
                'sort_order' => 4,
                'primary_category_id' => 2
            ],
            [
                'name' => 'メモリアル記念品',
                'sort_order' => 5,
                'primary_category_id' => 2
            ],
            [
                'name' => 'おむつケーキ',
                'sort_order' => 6,
                'primary_category_id' => 2
            ],
        ]);
    }
}
