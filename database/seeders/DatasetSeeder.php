<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dataset;

class DatasetSeeder extends Seeder
{
    public function run(): void
    {
        Dataset::insert([
            [
                'kode' => 'DS001',
                'judul' => 'Data Cuaca',
                'topik_id' => 1
            ],
            [
                'kode' => 'DS002',
                'judul' => 'Citra Mangrove',
                'topik_id' => 2
            ],
        ]);
    }
}