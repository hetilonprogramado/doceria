<?php

namespace App\Livewire\Funcionarios;

use App\Models\Cargo;
use App\Models\Funcionario as ModelsFuncionario;
use Livewire\Component;
use Carbon\Carbon;

class Funcionario extends Component
{
    public $nome;
    public $cpf;
    public $phone;
    public $cargo_id;
    public $email;
    public $salario;
    public $admissao;
    public $demissao;
    public $status;

    public $funcionarios = [];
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
        $this->funcionarios = ModelsFuncionario::where('nome', 'like', '%' . $this->pesquisa . '%')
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

        $funcionarios = ModelsFuncionario::findOrFail($id);
        
        $this->nome = $funcionarios->nome;
        $this->cpf = $funcionarios->cpf;
        $this->phone = $funcionarios->phone;
        $this->cargo_id = $funcionarios->cargo_id;
        $this->email = $funcionarios->email;
        $this->salario = $funcionarios->salario;
        $this->admissao = $funcionarios->admissao;
        $this->demissao = $funcionarios->demissao;
        $this->status = $funcionarios->status;

        $this->formShow = true;
    }

    public function cancelar() {
        $this->formShow = false;
        $this->reset([
            'nome',
            'cpf',
            'phone',
            'cargo_id',
            'email',
            'salario',
            'admissao',
            'demissao',
            'status'
        ]);
    }

    public function deletar()
    {
        $funcionarios = ModelsFuncionario::find($this->editingId);

        if ($funcionarios) {
            $funcionarios->delete();
            session()->flash('message', 'Funcionarios deletada com sucesso!');
        } else {
            session()->flash('message', 'Funcionarios não encontrada!');
        }

        // Recarrega a lista após deletar
        $this->funcionarios = ModelsFuncionario::all();

        $this->showDeleteModal = false;
    }

    protected function validarDados(): array{
        $rules = [
            'nome' => 'required|min:4',
            'cpf' => 'required|min:11|max:11',
            'phone' => 'nullable',
            'cargo_id' => 'nullable|integer|exists:cargos,id',
            'email' => 'nullable|email',
            'salario' => 'required|numeric',
            'admissao' => 'required|date',
            'demissao' => 'nullable|date',
            'status' => 'required|in:ativo,inativo,licenca',
        ];

        return $this->validate($rules);
    }

    public function salvar() {
        $this->validarDados();
        
        if ($this->formAcao == 'editar') {
            $funcionarios = ModelsFuncionario::findOrFail($this->editingId);
            $funcionarios->update([
                'nome' => $this->nome,
                'cpf' => $this->cpf,
                'phone' => $this->phone,
                'cargo_id' => $this->cargo_id,
                'email' => $this->email,
                'salario' => $this->salario,
                'admissao' => $this->admissao,
                'demissao' => $this->demissao,
                'status' => $this->status,
            ]);
            session()->flash('message', 'Funcionario atualizado com sucesso!');
        } else {
            ModelsFuncionario::create([
                'nome' => $this->nome,
                'cpf' => $this->cpf,
                'phone' => $this->phone,
                'cargo_id' => $this->cargo_id,
                'email' => $this->email,
                'salario' => $this->salario,
                'admissao' => $this->admissao,
                'demissao' => $this->demissao,
                'status' => $this->status,
            ]);
            session()->flash('message', 'Funcionario cadastrado com sucesso!');
        }
        
        // Limpa os campos do formulário e recarrega a lista
        $this->reset([
            'nome',
            'cpf',
            'phone',
            'cargo_id',
            'email',
            'salario',
            'admissao',
            'demissao',
            'status'
        ]);
        $this->formShow = false;
        $this->funcionarios = ModelsFuncionario::all();
    }

    public function mount()
    {
        $this->funcionarios = ModelsFuncionario::all();
        $this->cargos = Cargo::all();
    }

    public function render()
    {
        return view('livewire.funcionarios.funcionario');
    }
}
