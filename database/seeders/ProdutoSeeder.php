<?php

namespace Database\Seeders;

use App\Models\Produto;
use Illuminate\Database\Seeder;

class ProdutoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Produto::create([
            'nome' => 'Camiseta Básica',
            'descricao' => 'Camiseta 100% algodão, várias cores disponíveis.',
            'preco' => 49.90,
            'quantidade' => 30,
            'quantidade_minima' => 10,
        ]);

        Produto::create([
            'nome' => 'Calça Jeans',
            'descricao' => 'Calça jeans slim azul escuro.',
            'preco' => 129.90,
            'quantidade' => 15,
            'quantidade_minima' => 5,
        ]);

        Produto::create([
            'nome' => 'Jaqueta Couro Sintético',
            'descricao' => 'Jaqueta preta unissex em couro sintético.',
            'preco' => 199.90,
            'quantidade' => 8,
            'quantidade_minima' => 3,
        ]);
    }
}
