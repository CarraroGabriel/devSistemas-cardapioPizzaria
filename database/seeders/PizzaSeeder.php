<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PizzaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pizza')->insert([
            [
                'ds_tamanho' => 'Pequena',
                'vl_tamanho' => 25.00,
            ],
            [
                'ds_tamanho' => 'Média',
                'vl_tamanho' => 35.00,
            ],
            [
                'ds_tamanho' => 'Grande',
                'vl_tamanho' => 45.00,
            ],
            [
                'ds_tamanho' => 'Família',
                'vl_tamanho' => 60.00,
            ],
        ]);
    }
}
