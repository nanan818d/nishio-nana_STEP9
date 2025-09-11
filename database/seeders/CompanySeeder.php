<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('companies')->insert([
            [
                'company_name' => '西尾１株式会社',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_name' => 'ニシオ２有限会社',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_name' => 'Nishio3合同会社',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
