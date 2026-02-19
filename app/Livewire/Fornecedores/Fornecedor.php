<?php

namespace App\Livewire\Fornecedores;

use App\Models\Fornecedor as ModelsFornecedor;
use Livewire\Component;

class Fornecedor extends Component
{
    public $nome;
    public $cnpj;
    public $email;
    public $address;
    public $phone;
    public $contato;
    public $tipo_insumo;

    public $fornecedores = [];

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
        $this->fornecedores = ModelsFornecedor::where('nome', 'like', '%' . $this->pesquisa . '%')
            ->orWhere('email', 'like', '%' . $this->pesquisa . '%')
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

        $fornecedor = ModelsFornecedor::findOrFail($id);
        
        $this->nome = $fornecedor->nome;
        $this->cnpj = $fornecedor->cnpj;
        $this->email = $fornecedor->email;
        $this->address = $fornecedor->address;
        $this->phone = $fornecedor->phone;
        $this->contato = $fornecedor->contato;
        $this->tipo_insumo = $fornecedor->tipo_insumo;

        $this->formShow = true;
    }

    public function cancelar() {
        $this->formShow = false;
        $this->reset([
            'nome',
            'cnpj',
            'phone',
            'email',
            'contato',
            'address',
            'tipo_insumo',
        ]);
    }

    public function deletar()
    {
        $fornecedores = ModelsFornecedor::find($this->editingId);

        if ($fornecedores) {
            $fornecedores->delete();
            session()->flash('message', 'Fornecedores deletada com sucesso!');
        } else {
            session()->flash('message', 'Fornecedores não encontrada!');
        }

        // Recarrega a lista após deletar
        $this->fornecedores = ModelsFornecedor::all();

        $this->showDeleteModal = false;
    }

    protected function validarDados(): array{
        $rules = [
            'nome' => 'required|min:4',
            'cnpj' => 'required|min:9',
            'phone' => 'required|min:9',
            'email' => 'required|email',
            'contato' => 'required',
            'address' => 'required',
            'tipo_insumo' => 'required',
        ];

        return $this->validate($rules);
    }

    public function salvar() {
        $this->validarDados();
        
        if ($this->formAcao == 'editar') {
            $fornecedores = ModelsFornecedor::findOrFail($this->editingId);
            $fornecedores->update([
                'nome' => $this->nome,
                'cnpj' => $this->cnpj,
                'phone' => $this->phone,
                'email' => $this->email,
                'contato' => $this->contato,
                'address' => $this->address,
                'tipo_insumo' => $this->tipo_insumo,
            ]);
            session()->flash('message', 'Fornecedores atualizado com sucesso!');
        } else {
            ModelsFornecedor::create([
                'nome' => $this->nome,
                'cnpj' => $this->cnpj,
                'phone' => $this->phone,
                'email' => $this->email,
                'contato' => $this->contato,
                'address' => $this->address,
                'tipo_insumo' => $this->tipo_insumo,
            ]);
            session()->flash('message', 'Fornecedores cadastrado com sucesso!');
        }
        
        // Limpa os campos do formulário e recarrega a lista
        $this->reset([
            'nome',
            'cnpj',
            'phone',
            'email',
            'contato',
            'address',
            'tipo_insumo',
        ]);
        $this->formShow = false;
        $this->fornecedores = ModelsFornecedor::all();
    }

    public function mount()
    {
        $this->fornecedores = ModelsFornecedor::all();
    }

    public function render()
    {
        return view('livewire.fornecedores.fornecedor');
    }
}
