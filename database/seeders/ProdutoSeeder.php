<?php

namespace Database\Seeders;

use App\Models\Produto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdutoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produtos = Produto::get();
        if($produtos->count() == 0) {
            Produto::create(array(
                'id' => 1,
                'nome' => 'Bolo de Chocolate',
                'preco' => 50.00,
                'estoque' => 20,
                'categoria' => 'Bolos',
                'codigo' => 'BOLOCHOCOLATE',
                'descricao' => 'Delicioso bolo de chocolate com cobertura de ganache.',
                'modo_preparo' => 'Assar a massa, preparar a ganache e montar o bolo.',
                'disponivel' => 'disponivel',
                'fornecedor_id' => 1,
            ));
            Produto::create(array(
                'id' => 2,
                'nome' => 'Torta de Limão',
                'preco' => 30.00,
                'estoque' => 15,
                'categoria' => 'Tortas',
                'codigo' => 'TORTALIMAO',
                'descricao' => 'Torta de limão com base crocante e recheio cremoso.',
                'modo_preparo' => 'Preparar a base, o recheio e montar a torta.',
                'disponivel' => 'disponivel',
                'fornecedor_id' => 1,
            ));
        }
    }
}
