<?php

namespace App\Livewire\Categorias;

use App\Models\Categorias as ModelsCategorias;
use Livewire\Component;

class Categorias extends Component
{
    public $nome;
    public $descricao;

    public $categorias = [];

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
        $this->categorias = ModelsCategorias::where('nome', 'like', '%' . $this->pesquisa . '%')
            ->orWhere('descricao', 'like', '%' . $this->pesquisa . '%')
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

        $categoria = ModelsCategorias::findOrFail($id);
        
        $this->nome = $categoria->nome;
        $this->descricao = $categoria->descricao;

        $this->formShow = true;
    }

    public function cancelar() {
        $this->formShow = false;
        $this->reset([
            'nome',
            'descricao',
        ]);
    }

    public function deletar()
    {
        $categoria = ModelsCategorias::find($this->editingId);

        if ($categoria) {
            $categoria->delete();
            session()->flash('message', 'Categoria deletada com sucesso!');
        } else {
            session()->flash('message', 'Categoria não encontrada!');
        }

        // Recarrega a lista após deletar
        $this->categorias = ModelsCategorias::all();

        $this->showDeleteModal = false;
    }

    protected function validarDados(): array{
        $rules = [
            'nome' => 'required|min:4',
            'descricao' => 'required|min:10',
        ];

        return $this->validate($rules);
    }

    public function salvar() {
        $this->validarDados();
        
        if ($this->formAcao == 'editar') {
            $categoria = ModelsCategorias::findOrFail($this->editingId);
            $categoria->update([
                'nome' => $this->nome,
                'descricao' => $this->descricao,
            ]);
            session()->flash('message', 'Categoria atualizada com sucesso!');
        } else {
            ModelsCategorias::create([
                'nome' => $this->nome,
                'descricao' => $this->descricao,
            ]);
            session()->flash('message', 'Categoria cadastrada com sucesso!');
        }
        
        // Limpa os campos do formulário e recarrega a lista
        $this->reset([
            'nome',
            'descricao',
        ]);
        $this->formShow = false;
        $this->categorias = ModelsCategorias::all();
    }

    public function mount()
    {
        $this->categorias = ModelsCategorias::all();
    }

    public function render()
    {
        return view('livewire.categorias.categorias');
    }
}