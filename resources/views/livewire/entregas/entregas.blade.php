<!-- PÁGINA ENTREGAS -->
<div id="delivery" class="page-container active flex-col gap-4 p-4 sm:p-6 max-w-7xl mx-auto w-full fade-in">
    <h2 class="text-2xl font-bold text-gray-700">Pedidos para Entrega</h2>
    <div class="grid md:grid-cols-3 gap-4 mb-6">
        <div class="bg-blue-50 rounded-xl p-4 border border-blue-200">
            <p class="text-gray-600 text-sm">Pendentes</p>
            <p class="text-3xl font-bold text-blue-600" id="delivery-pending">{{ $countPending }}</p>
        </div>
        <div class="bg-green-50 rounded-xl p-4 border border-green-200">
            <p class="text-gray-600 text-sm">Entregues</p>
            <p class="text-3xl font-bold text-green-600" id="delivery-completed">{{ $countCompleted }}</p>
        </div>
        <div class="bg-red-50 rounded-xl p-4 border border-red-200">
            <p class="text-gray-600 text-sm">Cancelados</p>
            <p class="text-3xl font-bold text-red-600" id="delivery-canceled">{{ $countCanceled }}</p>
        </div>
    </div>
    <div id="delivery-list" class="space-y-4">
        <!-- Entregas listadas dinamicamente -->
            @foreach($entregas as $entrega)
                @php
                    $isOverdue = false;
                    if (!empty($entrega->data_entrega) && !in_array($entrega->status, ['concluido','cancelado'])) {
                        $isOverdue = \Carbon\Carbon::parse($entrega->data_entrega)->endOfDay()->lt(\Carbon\Carbon::now());
                    }
                @endphp

                <div class="bg-white rounded-xl p-6 shadow-md border-l-4 {{ $isOverdue ? 'border-red-400' : (in_array($entrega->status, ['pendente','preparando']) ? 'border-amber-400' : ($entrega->status === 'concluido' ? 'border-green-400' : 'border-red-400')) }}">
                    <div class="grid md:grid-cols-3 gap-4 items-start">
                        <div>
                            <p class="text-sm text-gray-500">Cliente</p>
                            <p class="font-bold text-lg text-gray-700">{{ $entrega->cliente_nome ?? $entrega->cliente->nome }}</p>
                            @if(!empty(optional($entrega->cliente)->phone))
                                <p class="text-xs text-gray-500">{{ optional($entrega->cliente)->phone }}</p>
                            @endif
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Produto</p>
                            <p class="font-bold text-lg text-gray-700">{{ $entrega->produto->nome }}</p>
                            <p class="text-xs text-gray-500">Qt: {{ $entrega->quantidade }}x</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-500">Data Entrega</p>
                            <p class="font-bold text-lg {{ $isOverdue ? 'text-red-600' : 'text-slate-700' }}">{{ !empty($entrega->data_entrega) ? \Carbon\Carbon::parse($entrega->data_entrega)->format('d/m/Y') : '' }}</p>
                            <div class="mt-2">
                                @if($isOverdue)
                                    <span class="inline-block bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">Atrasado</span>
                                @elseif(in_array($entrega->status, ['pendente','preparando']))
                                    <span class="inline-block bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm">Preparando</span>
                                @elseif($entrega->status === 'concluido')
                                    <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Entregue</span>
                                @else
                                    <span class="inline-block bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">Cancelado</span>
                                @endif
                            </div>
                            <div class="mt-3 flex justify-end gap-2">
                                @if(!in_array($entrega->status, ['concluido','cancelado']))
                                    <button wire:click.prevent="marcarEntregue({{ $entrega->id }})" class="px-3 py-1 bg-green-500 text-white rounded text-sm">Entregue</button>
                                    <button wire:click.prevent="cancelarEntrega({{ $entrega->id }})" class="px-3 py-1 bg-red-500 text-white rounded text-sm">Cancelar</button>
                                @endif
                            </div>
                        </div>
                    </div>
                    @if(!empty($entrega->observacao))
                        <div class="mt-4 text-sm text-gray-600 px-2">
                            <span class="align-top">📝</span>
                            <span class="ml-2">{{ $entrega->observacao }}</span>
                        </div>
                    @endif
                </div>
            @endforeach
            @if(count($entregas) === 0)
                <div id="delivery-empty" class="bg-white rounded-xl p-8 text-center text-gray-500">
                    <p class="text-lg">Nenhum pedido de entrega pendente.</p>
                </div>
            @endif
</div>