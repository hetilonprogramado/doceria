<?php

namespace App\Livewire\Cargos;

use App\Models\Cargo;
use Livewire\Component;

class Cargos extends Component
{
    public $nome;
    public $salario_inicial;
    public $descricao;

    public $cargos = [];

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
        $this->cargos = Cargo::where('nome', 'like', '%' . $this->pesquisa . '%')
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

        $cargo = Cargo::findOrFail($id);
        
        $this->nome = $cargo->nome;
        $this->salario_inicial = $cargo->salario_inicial;
        $this->descricao = $cargo->descricao;

        $this->formShow = true;
    }

    public function cancelar() {
        $this->formShow = false;
        $this->reset([
            'nome',
            'salario_inicial',
            'descricao',
        ]);
    }

    public function deletar()
    {
        $cargo = Cargo::find($this->editingId);

        if ($cargo) {
            $cargo->delete();
            session()->flash('message', 'Cargo deletado com sucesso!');
        } else {
            session()->flash('message', 'Cargo não encontrado!');
        }

        // Recarrega a lista após deletar
        $this->cargos = Cargo::all();

        $this->showDeleteModal = false;
    }

    protected function validarDados(): array{
        $rules = [
            'nome' => 'required|min:4',
            'salario_inicial' => 'required|numeric',
            'descricao' => 'required|min:10',
        ];

        return $this->validate($rules);
    }

    public function salvar() {
        $this->validarDados();
        
        if ($this->formAcao == 'editar') {
            $cargo = Cargo::findOrFail($this->editingId);
            $cargo->update([
                'nome' => $this->nome,
                'salario_inicial' => $this->salario_inicial,
                'descricao' => $this->descricao,
            ]);
            session()->flash('message', 'Cargo atualizado com sucesso!');
        } else {
            Cargo::create([
                'nome' => $this->nome,
                'salario_inicial' => $this->salario_inicial,
                'descricao' => $this->descricao,
            ]);
            session()->flash('message', 'Cargo cadastrado com sucesso!');
        }
        
        // Limpa os campos do formulário e recarrega a lista
        $this->reset([
            'nome',
            'salario_inicial',
            'descricao',
        ]);
        $this->formShow = false;
        $this->cargos = Cargo::all();
    }

    public function mount()
    {
        $this->cargos = Cargo::all();
    }

    public function render()
    {
        return view('livewire.cargos.cargos');
    }
}

