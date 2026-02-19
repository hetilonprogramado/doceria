<?php

namespace App\Livewire;

use App\Models\Produto;
use App\Models\Pedido;
use App\Models\Caixa;
use App\Models\Funcionario;
use Livewire\Component;

class Dashboard extends Component
{
    public $totalProdutos;
    public $totalPedidos;
    public $totalEntregas;
    public $totalFuncionarios;

    public function mount()
    {
        session()->put('pagina-titulo', 'Dashboard');

        $this->carregarDados();
    }

    public function carregarDados()
    {
        $this->totalProdutos = Produto::count();
        // Pedidos correspondem aos registros na tabela caixas (status: preparando, concluido, cancelado)
        $this->totalPedidos = Caixa::where('status', 'preparando')->count();
        // Entregas: contar registros com tipo_consumo = 'Entrega'
        $this->totalEntregas = Caixa::where('tipo_consumo', 'Entrega')->count();
        $this->totalFuncionarios = Funcionario::count();
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
