<?php

namespace Database\Seeders;

use App\Models\Adverties;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdvertiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Adverties::factory(2)->create();
    }
}
