<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JournalistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('journalists')->insert([
            'name' => 'Marcos',
            'surname' => 'Pérez',
            'email' => 'mmarcospperez2204@gmail.com',
            'password' => 'password123'
        ]);

        for ($i=0; $i < 5; $i++) {
            DB::table('journalists')->insert([
                'name' => 'Periodista' . $i,
                'surname' => 'Apellido' . $i,
                'email' => 'email' . $i . '@gmail.com',
                'password' => ''
            ]);
        }
    }
}
