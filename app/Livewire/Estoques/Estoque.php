<?php

namespace App\Livewire\Estoques;

use App\Models\Estoque as ModelsEstoque;
use App\Models\Produto;
use Livewire\Component;
use Carbon\Carbon;

use function Symfony\Component\Clock\now;

class Estoque extends Component
{
    public $codigo_barra;
    public $quantidade;
    public $data;
    public $tipo_de_movimento;
    public $produto_id;

    public $estoques = [];
    public $produtos = [];

    public $showDeleteModal = false;

    public $formAcao;
    public $formShow = false;
    public $editingId;

    public function editar($id) {
        $this->formAcao = 'editar';
        $this->editingId = $id;

        $estoques = ModelsEstoque::findOrFail($id);
        
        $this->codigo_barra = $estoques->codigo_barra;
        $this->quantidade = $estoques->quantidade;
        $this->data = $estoques->data;
        $this->tipo_de_movimento = $estoques->tipo_de_movimento;
        $this->produto_id = $estoques->produto_id;

        $this->formShow = true;
    }

    protected $rules = [
        'codigo_barra' => 'required|min:5',
        'quantidade' => 'required|integer|min:1',
        'data' => 'nullable|date',
        'tipo_de_movimento' => 'nullable|in:Entrada,Saida',
        'produto_id' => 'required|exists:produtos,id',
    ];

    public function mount()
    {
        $this->estoques = ModelsEstoque::all();
        $this->produtos = Produto::where('codigo',$this->codigo_barra)->get();
    }

    public function listProdutos()
    {
        $this->produtos = Produto::where('codigo',$this->codigo_barra)->get();

        if ($this->produtos->count() === 1) {
            $this->produto_id = $this->produtos->first()->id;
        }
    }

    // Atualiza a lista automaticamente quando o código de barras é alterado
    public function updatedCodigoBarra()
    {
        $this->listProdutos();
    }

    public function salvar()
    {
        $this->validate();

        ModelsEstoque::create([
            'codigo_barra' => $this->codigo_barra,
            'quantidade' => $this->quantidade,
            'data' => now(),
            'tipo_de_movimento' => $this->tipo_de_movimento,
            'produto_id' => $this->produto_id,
        ]);

        $this->reset(
            'codigo_barra',
            'quantidade',
            'data',
            'tipo_de_movimento',
            'produto_id',
        );

        $this->estoques = ModelsEstoque::all(); // atualiza tabela
        session()->flash('message', 'Estoque cadastrado com sucesso!');
    }

    public fun

    public function render()
    {
        return view('livewire.estoques.estoque');
    }
}
