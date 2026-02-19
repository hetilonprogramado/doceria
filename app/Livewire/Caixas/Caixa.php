<?php

namespace App\Livewire\Caixas;

use App\Models\Caixa as ModelsCaixa;
use App\Models\Cliente;
use App\Models\Produto;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Caixa extends Component
{
    public $cliente;
    public $telefone;
    public $produto_id;
    public $quantidade;
    public $tipo_consumo;
    public $forma_pagamento;
    public $total_valor;
    public $valor;
    public $observacao;
    public $data_venda;
    public $data_entrega;
    public $cliente_id;
    public $tipo_cliente;
    public $status;
    public $totalDia = 0;

    public $vendas = [];
    public $carrinho = [];
    public $clientes = [];
    public $produtos = [];

    public function mount()
    {
        $this->tipo_cliente = 'Existente';
        $this->tipo_consumo = 'No Local';
        $this->forma_pagamento = 'Dinheiro';

        $this->carregarResumoVendas();
        $this->clientes = Cliente::all();
        $this->produtos = Produto::all();
        $this->carrinho = [];
        $this->atualizarTotalCarrinho();
    }

    protected function carregarResumoVendas(): void
    {
        $this->vendas = ModelsCaixa::all();
        $this->totalDia = (float) ModelsCaixa::whereDate('created_at', now()->toDateString())->sum('total_valor');
    }

    public function adicionarAoCarrinho()
    {
        if (empty($this->produto_id)) {
            session()->flash('error', 'Selecione um produto para adicionar.');
            return;
        }

        $produto = Produto::find($this->produto_id);
        if (!$produto) {
            session()->flash('error', 'Produto inválido.');
            return;
        }

        $quantidade = (int) ($this->quantidade ?? 1);
        if ($quantidade < 1) { $quantidade = 1; }

        $preco = $produto->preco ?? 0;

        $total = $preco * $quantidade;

        $this->carrinho[] = [
            'produto_id' => $produto->id,
            'produto_nome' => $produto->nome,
            'preco' => $preco,
            'quantidade' => $quantidade,
            'total_valor' => $total,
        ];

        $this->reset(['produto_id', 'quantidade']);
        $this->atualizarTotalCarrinho();
    }

    public function removerDoCarrinho($index)
    {
        if (isset($this->carrinho[$index])) {
            unset($this->carrinho[$index]);
            $this->carrinho = array_values($this->carrinho);
        }
        $this->atualizarTotalCarrinho();
    }

    protected function atualizarTotalCarrinho()
    {
        $this->total_valor = array_sum(array_map(function ($i) {
            return isset($i['total_valor']) ? $i['total_valor'] : 0;
        }, $this->carrinho));

        // também preenche o campo ligado na view (`valor`) para conforto
        $this->valor = $this->total_valor;
    }

    protected function validarDados(): array{
        $rules = [
            'cliente' => 'nullable|string|max:255',
            'telefone' => 'nullable|string|max:20',
            'tipo_consumo' => 'required|string|in:No Local,Entrega',
            'forma_pagamento' => 'required|string|in:Dinheiro,Débito,Crédito,Pix,Boleto',
            'observacao' => 'nullable|string|max:500',
            'data_venda' => 'required|date',
            'data_entrega' => 'nullable|date',
            'tipo_cliente' => 'required|string|in:Existente,NaoExistente',
            'cliente_id' => 'nullable|integer|exists:clientes,id',
            'status' => 'required|string|in:preparando,entregue',

        ];

        return $this->validate($rules);
    }

    public function registrarVenda() {
        // Validar informações do cliente e forma de pagamento
        $this->validarDados();

        if (count($this->carrinho) === 0) {
            session()->flash('error', 'Adicione pelo menos um produto ao carrinho antes de registrar a venda.');
            return;
        }

        foreach ($this->carrinho as $item) {
            ModelsCaixa::create([
                'cliente' => $this->cliente,
                'telefone' => $this->telefone,
                'produto_id' => $item['produto_id'],
                'quantidade' => $item['quantidade'],
                'tipo_consumo' => $this->tipo_consumo,
                'forma_pagamento' => $this->forma_pagamento,
                'total_valor' => $item['total_valor'],
                'observacao' => $this->observacao,
                'data_venda' => now()->format('d/m/Y H:i:s'),
                'data_entrega' => $this->data_entrega,
                'cliente_id' => $this->cliente_id,
                'tipo_cliente' => $this->tipo_cliente,
                'status' => 'preparando',
            ]);
        }

        // Atualiza lista de vendas persistidas e limpa o carrinho/fields
        $this->carregarResumoVendas();
        $this->carrinho = [];
        $this->atualizarTotalCarrinho();

        $this->reset([
            'cliente',
            'telefone',
            'produto_id',
            'quantidade',
            'tipo_consumo',
            'forma_pagamento',
            'total_valor',
            'observacao',
            'data_venda',
            'data_entrega',
            'tipo_cliente',
        ]);

        session()->flash('message', 'Venda registrada com sucesso!');
    }

    public function render()
    {
        return view('livewire.caixas.caixa');
    }
}
