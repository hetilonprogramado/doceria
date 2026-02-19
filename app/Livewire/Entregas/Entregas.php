<?php

namespace App\Livewire\Entregas;

use Livewire\Component;
use App\Models\Caixa;

class Entregas extends Component
{
    public $entregas = [];
    public $countPending = 0;
    public $countCompleted = 0;
    public $countCanceled = 0;
    protected $listeners = [
        'caixaStatusUpdated' => 'refreshCounts'
    ];

    public function mount()
    {
        $this->loadEntregas();
        $this->loadCounts();
    }

    protected function loadEntregas()
    {
        $this->entregas = Caixa::where('tipo_consumo', 'Entrega')->orderBy('data_venda', 'desc')->get();
    }

    protected function loadCounts()
    {
        // Contagem de pendentes inclui status pendente/preparando
        // e também pedidos cuja data_entrega já passou e que não foram concluídos/cancelados
        $this->countPending = Caixa::where('tipo_consumo', 'Entrega')
            ->where(function($q) {
                $q->whereIn('status', ['pendente', 'preparando'])
                  ->orWhere(function($q2) {
                      $q2->whereDate('data_entrega', '<', now()->toDateString())
                         ->whereNotIn('status', ['concluido', 'cancelado']);
                  });
            })->count();

        $this->countCompleted = Caixa::where('tipo_consumo', 'Entrega')
            ->where('status', 'concluido')->count();

        $this->countCanceled = Caixa::where('tipo_consumo', 'Entrega')
            ->where('status', 'cancelado')->count();
    }

    public function refreshCounts()
    {
        $this->loadCounts();
    }

    public function marcarEntregue($id)
    {
        $pedido = Caixa::find($id);
        if ($pedido) {
            $pedido->status = 'concluido';
            $pedido->save();
            $this->loadEntregas();
            $this->loadCounts();
        }
    }

    public function cancelarEntrega($id)
    {
        $pedido = Caixa::find($id);
        if ($pedido) {
            $pedido->status = 'cancelado';
            $pedido->save();
            $this->loadEntregas();
            $this->loadCounts();
        }
    }

    public function render()
    {
        return view('livewire.entregas.entregas');
    }
}
