<?php

namespace App\Livewire\Clientes;

use Livewire\Component;
use App\Models\Cliente as ClienteModel;
use Carbon\Carbon;

class Cliente extends Component
{
    public $nome;
    public $phone;
    public $email;
    public $address;
    public $data_nasc;
    public $prospeccao;
    public $observacao;
    public $cpf;

    public $clients = [];
    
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
        $this->clients = ClienteModel::where('nome', 'like', '%' . $this->pesquisa . '%')
            ->orWhere('email', 'like', '%' . $this->pesquisa . '%')
            ->orderBy('created_at', 'asc')
            ->get();
        $this->computeCategorias();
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

        $clients = ClienteModel::findOrFail($id);
        
        $this->nome = $clients->nome;
        $this->email = $clients->email;
        $this->phone = $clients->phone;
        $this->address = $clients->address;
        $this->data_nasc = $clients->data_nasc;
        $this->observacao = $clients->observacao;
        $this->cpf = $clients->cpf;

        $this->formShow = true;
    }

    public function cancelar() {
        $this->formShow = false;
        $this->reset([
            'nome',
            'email',
            'phone',
            'address',
            'data_nasc',
            'prospeccao',
            'observacao',
            'cpf'
        ]);
    }

    public function deletar()
    {
        $cliente = ClienteModel::find($this->editingId);

        if ($cliente) {
            $cliente->delete();
            session()->flash('message', 'Cliente deletada com sucesso!');
        } else {
            session()->flash('message', 'Cliente não encontrada!');
        }

        // Recarrega a lista após deletar
        $this->clients = ClienteModel::orderBy('created_at', 'asc')->get();
        $this->computeCategorias();

        $this->showDeleteModal = false;
    }

    protected function validarDados(): array{
        $rules = [
            'nome' => 'required|min:4',
            'email' => 'nullable|email',
            'phone' => 'nullable|min:8',
            'address' => 'nullable|min:4',
            'data_nasc' => 'nullable|date',
            'prospeccao' => 'nullable|date',
            'observacao' => 'nullable|string',
            'cpf' => 'required|string|size:11',
        ];

        return $this->validate($rules);
    }

    public function salvar() {
        $this->validarDados();

        // preenche prospeccao com a data atual ao cadastrar
        $prospeccaoData = now()->format('Y-m-d');

        if ($this->formAcao == 'editar') {
            $clients = ClienteModel::findOrFail($this->editingId);
            $clients->update([
                'nome' => $this->nome,
                'email' => $this->email,
                'phone' => $this->phone,
                'address' => $this->address,
                'data_nasc' => $this->data_nasc,
                'observacao' => $this->observacao,
                'cpf' => $this->cpf,
            ]);
            session()->flash('message', 'Cliente atualizado com sucesso!');
        } else {
            $clent = ClienteModel::create([
                'nome' => $this->nome,
                'email' => $this->email,
                'phone' => $this->phone,
                'address' => $this->address,
                'data_nasc' => $this->data_nasc,
                'prospeccao' => $prospeccaoData,
                'observacao' => $this->observacao,
                'cpf' => $this->cpf,
            ]);
            session()->flash('message', 'Cliente cadastrado com sucesso!');
        }
        
        // Limpa os campos do formulário e recarrega a lista
        $this->reset([
            'nome',
            'email',
            'phone',
            'address',
            'data_nasc',
            'prospeccao',
            'observacao',
            'cpf'
        ]);
        $this->formShow = false;
        $this->clients = ClienteModel::orderBy('created_at', 'asc')->get();
        $this->computeCategorias();
    }

    public function mount()
    {
        $this->clients = ClienteModel::orderBy('created_at', 'asc')->get();
        $this->computeCategorias();
    }

    protected function computeCategorias($vipPercent = 10, $habitualPercent = 20, $novoPercent = 10)
    {
        $clientes = $this->clients;
        $total = $clientes->count();
        if ($total === 0) return;

        $vipLimit = max(1, (int) floor($total * ($vipPercent / 100)));
        $habitualLimit = (int) floor($total * ($habitualPercent / 100));
        $novoLimit = max(1, (int) floor($total * ($novoPercent / 100)));

        foreach ($clientes->values() as $index => $cliente) {
            if ($index < $vipLimit) {
                $cliente->categoria = 'VIP';
            } elseif ($index < $vipLimit + $habitualLimit) {
                $cliente->categoria = 'Habitual';
            } elseif ($index >= $total - $novoLimit) {
                $cliente->categoria = 'Novo';
            } else {
                $cliente->categoria = 'Regular';
            }
        }

        $this->clients = $clientes;
    }

    /**
     * Classifica clientes por data de criação:
     * - os mais antigos viram 'VIP' (top X%),
     * - os seguintes viram 'Habitual' (próximo Y%),
     * - os mais novos viram 'Novo' (últimos Z%).
     * Percentuais são inteiros (ex.: 10 = 10%).
     */
    public function classificarClientes(int $vipPercent = 10, int $habitualPercent = 20, int $novoPercent = 10)
    {
        $clientes = ClienteModel::orderBy('created_at', 'asc')->get();
        $total = $clientes->count();

        if ($total === 0) {
            session()->flash('message', 'Nenhum cliente para classificar.');
            return;
        }

        // converte percentuais em limites
        $vipLimit = max(1, (int) floor($total * ($vipPercent / 100)));
        $habitualLimit = (int) floor($total * ($habitualPercent / 100));
        $novoLimit = max(1, (int) floor($total * ($novoPercent / 100)));

        foreach ($clientes->values() as $index => $cliente) {
            // índice começa em 0 (0 = mais antigo)
            if ($index < $vipLimit) {
                $cliente->prospeccao = 'VIP';
            } elseif ($index < $vipLimit + $habitualLimit) {
                $cliente->prospeccao = 'Habitual';
            } elseif ($index >= $total - $novoLimit) {
                $cliente->prospeccao = 'Novo';
            } else {
                $cliente->prospeccao = 'Regular';
            }
            $cliente->save();
        }

        $this->clients = ClienteModel::all();
        session()->flash('message', 'Classificação de clientes atualizada.');
    }

    public function render()
    {
        return view('livewire.clientes.clientes');
    }
}
