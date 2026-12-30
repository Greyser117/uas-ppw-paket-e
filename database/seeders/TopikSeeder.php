<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Topik;

class TopikSeeder extends Seeder
{
    public function run(): void
    {
        Topik::insert([
            ['nama' => 'Iklim'],
            ['nama' => 'Kelautan'],
        ]);
    }
}