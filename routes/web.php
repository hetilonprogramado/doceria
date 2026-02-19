<?php

use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Livewire\Volt\Volt;

Livewire::setUpdateRoute(function ($handle) {
    return Route::post(env('LIVEWIRE_UPDATE_URI'), $handle);
});
/*
|--------------------------------------------------------------------------
| Raiz
|--------------------------------------------------------------------------
| Sempre manda para o login
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Rotas protegidas (auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    | Dashboard / Início
    */
    Volt::route('dashboard', 'dashboard')->name('dashboard');
    Volt::route('inicio', 'dashboard')->name('inicio');

    /*
    | Operações Principais
    */
    Volt::route('caixa', 'caixas.caixa')->name('caixa');
    Volt::route('cardapios', 'cardapio.cardapio')->name('cardapios');

    /*
    | Estoque e Produtos
    */
    Volt::route('produtos', 'produtos.produto')->name('produtos');
    Volt::route('estoque', 'estoques.estoque')->name('estoque');
    Volt::route('fornecedores', 'fornecedores.fornecedor')->name('fornecedores');

    /*
    | Vendas e Funcionários
    */
    Volt::route('entregas', 'entregas.entregas')->name('entregas');
    Volt::route('funcionarios', 'funcionarios.funcionario')->name('funcionarios');
    Volt::route('pedidos', 'pedidos.pedidos')->name('pedidos');

    /*
    | Biblioteca e Configurações
    */
    Volt::route('biblioteca', 'bibliotecas.biblioteca')->name('biblioteca');
    Volt::route('configuracoes', 'configuracoes.configuracao')->name('configuracoes');

    /*
    | Clientes    
    */
    Volt::route('clientes', 'clientes.cliente')->name('clientes');

    /*
    | Cargos
    */
    Volt::route('cargos', 'cargos.cargos')->name('cargos');

    /*
    | Categorias
    */
    Volt::route('categorias', 'categorias.categorias')->name('categorias');


    /*
    | Perfil
    */
    Route::view('profile', 'profile')->name('profile');
});

/*
|--------------------------------------------------------------------------
| Autenticação (Volt)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
