<?php

namespace App\Livewire\Cardapio;

use App\Models\Produto;
use Livewire\Component;

class Cardapio extends Component
{
    public $produtos = [];
    public $receita = false;
    public $receitaProduct = null;
    public $editingId;

    public function mount()
    {
        // Carregar os produtos disponíveis para venda
        $this->produtos = Produto::where('disponivel', true)->get();
    }

    public function cancelarReceita()
    {
        $this->receita = false;
        $this->receitaProduct = null;
    }

    public function entrarReceita($id)
    {
        // encontra o produto e abre o modal com os detalhes da receita
        $produto = Produto::find($id);
        if ($produto) {
            $this->receitaProduct = $produto;
            $this->receita = true;
        }
    }

    public function render()
    {
        return view('livewire.cardapio.cardapio');
    }
}
