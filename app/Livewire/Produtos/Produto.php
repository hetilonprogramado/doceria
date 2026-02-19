<?php

namespace App\Livewire\Produtos;

use App\Models\Fornecedor;
use App\Models\Produto as ModelsProduto;
use Livewire\Component;

class Produto extends Component
{
    public $nome;
    public $preco;
    public $estoque;
    public $categoria;
    public $codigo;
    public $fornecedor;
    public $descricao;
    public $modo_preparo;
    public $disponivel = true;
    public $fornecedor_id;

    public $fornecedores = [];

    public $produtos = [];
    
    public $showDeleteModal = false;

    public $pesquisa = '';

    public $formAcao;
    public $formShow = false;
    public $editingId;

    public function cancelarExclusao()
    {
        $this->showDeleteModal = false;
    }

    public function confirmarExclusao($id)
    {
        $this->showDeleteModal = true;
        $this->editingId = $id;
    }

    public function atualizarLista(){
        $this->produtos = ModelsProduto::where('nome', 'like', '%' . $this->pesquisa . '%')
            ->orWhere('codigo', 'like', '%' . $this->pesquisa . '%')
            ->get();
    }

    public function updatedPesquisa(){
        $this->atualizarLista();
    }

    public function cadastrar() {
        $this->formAcao = 'cadastrar';
        $this->editingId = null;
        $this->formShow = true;
    }

    public function editar($id) {
        $this->formAcao = 'editar';
        $this->editingId = $id;

        $produtos = ModelsProduto::findOrFail($id);
        
        $this->nome = $produtos->nome;
        $this->preco = $produtos->preco;
        $this->estoque = $produtos->estoque;
        $this->categoria = $produtos->categoria;
        $this->codigo = $produtos->codigo;
        $this->fornecedor_id = $produtos->fornecedor_id;
        $this->descricao = $produtos->descricao;
        $this->modo_preparo = $produtos->modo_preparo;
        $this->disponivel = $produtos->disponivel;

        $this->formShow = true;
    }

    public function cancelar() {
        $this->formShow = false;
        $this->reset([
            'nome',
            'preco',
            'estoque',
            'categoria',
            'codigo',
            'fornecedor_id',
            'descricao',
            'modo_preparo',
            'disponivel'
        ]);
    }

    public function deletar()
    {
        $produtos = ModelsProduto::find($this->editingId);

        if ($produtos) {
            $produtos->delete();
            session()->flash('message', 'Produtos deletada com sucesso!');
        } else {
            session()->flash('message', 'Produtos não encontrada!');
        }

        // Recarrega a lista após deletar
        $this->produtos = ModelsProduto::all();

        $this->showDeleteModal = false;
    }

    protected function validarDados(): array{
        $rules = [
            'nome' => 'required|min:4',
            'preco' => 'required|numeric',
            'estoque' => 'required|numeric',
            'categoria' => 'required',
            'codigo' => 'required',
            'fornecedor_id' => 'nullable|exists:fornecedores,id',
            'descricao' => 'nullable|string',
            'modo_preparo' => 'nullable|string',
            'disponivel' => 'boolean',
        ];

        return $this->validate($rules);
    }

    public function salvar() {
        $this->validarDados();
        
        if ($this->formAcao == 'editar') {
            $produtos = ModelsProduto::findOrFail($this->editingId);
            $produtos->update([
                'nome' => $this->nome,
                'preco' => $this->preco,
                'estoque' => $this->estoque,
                'categoria' => $this->categoria,
                'codigo' => $this->codigo,
                'fornecedor_id' => $this->fornecedor_id,
                'descricao' => $this->descricao,
                'modo_preparo' => $this->modo_preparo,
                'disponivel' => $this->disponivel,
            ]);
            session()->flash('message', 'Produto atualizado com sucesso!');
        } else {
            ModelsProduto::create([
                'nome' => $this->nome,
                'preco' => $this->preco,
                'estoque' => $this->estoque,
                'categoria' => $this->categoria,
                'codigo' => $this->codigo,
                'fornecedor_id' => $this->fornecedor_id,
                'descricao' => $this->descricao,
                'modo_preparo' => $this->modo_preparo,
                'disponivel' => $this->disponivel,
            ]);
            session()->flash('message', 'Produto cadastrado com sucesso!');
        }
        
        // Limpa os campos do formulário e recarrega a lista
        $this->reset([
            'nome',
            'preco',
            'estoque',
            'categoria',
            'codigo',
            'fornecedor_id',
            'descricao',
            'modo_preparo',
            'disponivel'
        ]);
        $this->formShow = false;
        $this->produtos = ModelsProduto::all();
    }

    public function mount()
    {
        $this->produtos = ModelsProduto::all();
        $this->fornecedores = Fornecedor::all();
    }

    public function render()
    {
        return view('livewire.produtos.produto');
    }
}
