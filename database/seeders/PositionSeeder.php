<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('positions')->insert([
            [
                'code' => 'FE',
                'name' => 'FrontEnd Developer',
                'description' => 'Front End Developer',
            ],
            [
                'code' => 'BE',
                'name' => 'BackEnd Developer',
                'description' => 'Back End Developer',
            ],
            [
                'code' => 'SA',
                'name' => 'SystemAnalist',
                'description' => 'System Analist',
            ],
        ]);

        Position::factory()->count(5)->create();
    }
}
