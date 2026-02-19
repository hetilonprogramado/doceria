<?php

namespace Database\Seeders;

use App\Models\Caixa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CaixaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $caixas = Caixa::get();
        if($caixas->count() == 0) {
            Caixa::create(array(
                'id' => 1,
                'cliente_id' => 1,
                'cliente_nome' => 'João Silva',
                'telefone' => '11987654321',
                'produto_id' => 1,
                'quantidade' => 2,
                'tipo_consumo' => 'No Local',
                'forma_pagamento' => 'Dinheiro',
                'total_valor' => 50.00,
                'status' => 'preparando',
                'observacao' => 'Sem cobertura',
            ));
            Caixa::create(array(
                'id' => 2,
                'cliente_id' => 2,
                'cliente_nome' => 'Maria Oliveira',
                'telefone' => '11912345678',
                'produto_id' => 2,
                'quantidade' => 1,
                'tipo_consumo' => 'Entrega',
                'forma_pagamento' => 'Débito',
                'total_valor' => 30.00,
                'status' => 'preparando',
                'observacao' => 'Com cobertura',
                'data_entrega' => '2026-03-10',
            ));
        }
    }
}
