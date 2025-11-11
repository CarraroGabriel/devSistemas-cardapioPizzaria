<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusPedidoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('status_pedido')->insert([
            [
                'ds_status' => 'Recebido',
            ],
            [
                'ds_status' => 'Em Preparação',
            ],
            [
                'ds_status' => 'Assando no Forno',
            ],
            [
                'ds_status' => 'Pronto para Entrega',
            ],
            [
                'ds_status' => 'Saiu para Entrega',
            ],
            [
                'ds_status' => 'Entregue',
            ],
            [
                'ds_status' => 'Cancelado',
            ],
        ]);
    }
}
