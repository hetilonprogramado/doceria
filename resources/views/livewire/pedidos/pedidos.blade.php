<!-- PÁGINA PEDIDOS -->
<div id="orders" class="page-container active flex-col gap-4 p-4 sm:p-6 max-w-7xl mx-auto w-full fade-in">
   <h2 class="text-2xl font-bold text-gray-700">Gerenciamento de Pedidos</h2>
   <div class="flex gap-2 mb-4">
      <button wire:click="setFilter('all')" id="filter-all-orders" type="button" class="px-4 py-2 rounded-lg bg-slate-600 text-white hover:bg-slate-700 transition text-sm font-medium"> 📋 Todos </button> 
      <button wire:click="setFilter('preparando')" id="filter-preparing" type="button" class="px-4 py-2 rounded-lg bg-amber-100 text-amber-800 hover:bg-amber-200 transition text-sm font-medium"> ⏳ Em Preparo </button>
      <button wire:click="setFilter('concluido')" id="filter-completed" type="button" class="px-4 py-2 rounded-lg bg-green-100 text-green-800 hover:bg-green-200 transition text-sm font-medium"> ✓ Concluídos </button> 
      <button wire:click="setFilter('cancelado')" id="filter-canceled" type="button" class="px-4 py-2 rounded-lg bg-red-100 text-red-800 hover:bg-red-200 transition text-sm font-medium"> ✕ Cancelados </button>
   </div>
   <div id="orders-list" class="space-y-4">
      <!-- Pedidos listados dinamicamente -->
      @foreach($pedidos as $pedido)
         @php
            // normaliza o status para comparações (tudo em lowercase, sem acento opcional)
            $rawStatus = isset($pedido->status) ? (string) $pedido->status : '';
            $status = mb_strtolower($rawStatus);
            // padroniza acentos removendo possíveis diferenças (ex.: concluido vs concluído)
            $status = str_replace(['ú','í','ó','ã','ç'], ['u','i','o','a','c'], $status);
            $border = $status === 'preparando' ? 'border-amber-400' : ($status === 'concluido' ? 'border-green-400' : 'border-red-400');
         @endphp

         <div class="bg-white rounded-xl p-6 shadow-md border-l-4 {{ $border }}">
            <div class="grid md:grid-cols-3 gap-4 items-start">
               <div>
                  <p class="text-sm text-gray-500">Cliente</p>
                  <p class="font-bold text-lg text-gray-700">{{ $pedido->cliente_nome ?? $pedido->cliente->nome }}</p>
                    @if(!empty(optional($pedido->cliente)->phone))
                      <p class="text-xs text-gray-500">{{ optional($pedido->cliente)->phone }}</p>
                    @endif
               </div>
               <div>
                  <p class="text-sm text-gray-500">Produto</p>
                  <p class="font-bold text-lg text-gray-700">{{ $pedido->produto->nome }}</p>
                  <p class="text-xs text-gray-500">Qt: {{ $pedido->quantidade }}x</p>
               </div>
               <div class="text-right">
                  <p class="text-sm text-gray-500">Total</p>
                  <p class="font-bold text-lg text-slate-700">R$ {{ number_format($pedido->total_valor ?? 0, 2, ',', '.') }}</p>
                  <div class="mt-2">
                     @if($status === 'preparando')
                        <span class="inline-block bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm">Preparando</span>
                     @elseif($status === 'concluido')
                        <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Concluído</span>
                     @else
                        <span class="inline-block bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">Cancelado</span>
                     @endif
                  </div>
               </div>
            </div>

            <div class="mt-4 text-sm text-gray-600">
               <p class="font-semibold">Status:</p>
               <div class="mt-2">
                  <div class="flex items-center gap-2 text-gray-500"><span>📅</span><span>Data Entrega: {{ $pedido->data_entrega }}</span></div>
                  <div class="flex items-center gap-2 mt-1 text-gray-500"><span>📝</span><span>Obs: {{ $pedido->observacao }}</span></div>
               </div>
            </div>

            <div class="mt-6 border-t pt-4">
               @if($status === 'preparando')
                  <div class="grid md:grid-cols-2 gap-4">
                     <button wire:click="marcarConcluido({{ $pedido->id }})" class="w-full bg-green-500 hover:bg-green-600 text-white py-3 rounded-md font-semibold">✓ Concluído</button>
                     <button wire:click="cancelarPedido({{ $pedido->id }})" class="w-full bg-red-500 hover:bg-red-600 text-white py-3 rounded-md font-semibold">✕ Cancelar</button>
                  </div>
               @endif
            </div>
         </div>
      @endforeach
   </div>
   @if($pedidos->isEmpty())
      <div id="orders-empty" class="bg-white rounded-xl p-8 text-center text-gray-500">
         <p class="text-lg">Nenhum pedido registrado.</p>
      </div>
   @endif
</div>