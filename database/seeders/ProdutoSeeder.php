<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdutoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('produto')->insert([
            // Refrigerantes
            [
                'nm_produto' => 'Coca-Cola 2L',
                'vl_produto' => 12.00,
            ],
            [
                'nm_produto' => 'Guaraná Antarctica',
                'vl_produto' => 10.00,
            ],
            [
                'nm_produto' => 'Fanta Laranja',
                'vl_produto' => 9.50,
            ],
            [
                'nm_produto' => 'Sprite',
                'vl_produto' => 9.00,
            ],
            
            // Doces/Sobremesas
            [
                'nm_produto' => 'Brownie',
                'vl_produto' => 18.00,
            ],
            [
                'nm_produto' => 'Kit-Kat',
                'vl_produto' => 12.00,
            ],
            [
                'nm_produto' => 'Balas Sortidas',
                'vl_produto' => 10.00,
            ],
            
            // Acompanhamentos
            [
                'nm_produto' => 'Molho Extra',
                'vl_produto' => 3.00,
            ],
            [
                'nm_produto' => 'Ketchup',
                'vl_produto' => 2.00,
            ],
            [
                'nm_produto' => 'Mostarda',
                'vl_produto' => 2.00,
            ],
        ]);
    }
}
