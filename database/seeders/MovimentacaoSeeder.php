<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MovimentacaoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('movimentacaos')->insert([
            [
                'produto_id' => 1,
                'tipo' => 'entrada',
                'quantidade' => 10,
                'string' => '2025-11-04',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'produto_id' => 2,
                'tipo' => 'saida',
                'quantidade' => 3,
                'string' => '2025-11-04',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'produto_id' => 3,
                'tipo' => 'entrada',
                'quantidade' => 5,
                'string' => '2025-11-04',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
