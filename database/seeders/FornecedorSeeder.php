<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FornecedorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fornecedores = \App\Models\Fornecedor::get();
        if($fornecedores->count() == 0) {
            \App\Models\Fornecedor::create(array(
                'id' => 1,
                'nome' => 'Fornecedor Exemplo',
                'email' => 'fornecedor@example.com',
                'cnpj' => '12.345.678/0001-90',
                'address' => 'Rua Exemplo, 123, Cidade, Estado',
                'phone' => '(11) 98765-4321',
                'contato' => 'Maria Silva',
                'tipo_insumo' => 'Ingredientes para confeitaria',
            ));
        }
    }
}
