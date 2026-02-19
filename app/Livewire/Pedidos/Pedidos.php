<?php

namespace App\Livewire\Pedidos;

use App\Models\Caixa;
use App\Models\Produto;
use Livewire\Component;

class Pedidos extends Component
{
    public $caixa;
    public $pedidos = [];
    public $filter = 'all';

    public function mount()
    {
        $this->loadPedidos();
    }

    protected function loadPedidos()
    {
        $query = Caixa::query();

        if ($this->filter === 'preparando') {
            $query->where('status', 'preparando');
        } elseif ($this->filter === 'concluido') {
            $query->where('status', 'concluido');
        } elseif ($this->filter === 'cancelado') {
            $query->where('status', 'cancelado');
        }

        $this->pedidos = $query->orderBy('data_venda', 'desc')->get();
    }

    public function setFilter($filter)
    {
        $this->filter = $filter;
        $this->loadPedidos();
    }

    public function marcarConcluido($id)
    {
        $pedido = Caixa::find($id);
        if ($pedido) {
            $pedido->status = 'concluido';
            $pedido->save();
            $this->loadPedidos();
            $this->emit('caixaStatusUpdated');
        }
    }

    public function cancelarPedido($id)
    {
        $pedido = Caixa::find($id);
        if ($pedido) {
            $pedido->status = 'cancelado';
            $pedido->save();
            $this->loadPedidos();
            $this->emit('caixaStatusUpdated');
        }
    }

    public function render()
    {
        return view('livewire.pedidos.pedidos');
    }
}
