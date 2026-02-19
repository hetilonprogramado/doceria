<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UserSeeder::class);
        $this->call(ClienteSeeder::class);
        $this->call(FornecedorSeeder::class);
        $this->call(ProdutoSeeder::class);
        $this->call(CaixaSeeder::class);
    }
}
