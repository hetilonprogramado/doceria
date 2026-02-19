<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clientes = Cliente::get();
        if($clientes->count() == 0) {
            Cliente::create(array(
                'id' => 1,
                'nome' => 'João Silva',
                'phone' => '(11) 98765-4321',
                'cpf' => '123.456.789-00',
            ));
            Cliente::create(array(
                'id' => 2,
                'nome' => 'Maria Oliveira',
                'phone' => '(11) 91234-5678',
                'cpf' => '987.654.321-00',
            ));
        }
    }
}
