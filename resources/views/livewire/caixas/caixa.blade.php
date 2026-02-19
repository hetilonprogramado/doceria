<!-- PÁGINA CAIXA -->
<div id="cashier" class="page-container active flex-col gap-4 p-4 sm:p-6 max-w-7xl mx-auto w-full fade-in">
     <h2 class="text-2xl text-gray-700 font-bold">Caixa - Registrar Venda</h2>
          <div class="grid md:grid-cols-3 gap-4 mb-6">
               @php
                    $total = collect($vendas)->sum('total_valor');
                    $count = count($vendas);
               @endphp
               <div class="bg-green-50 rounded-xl p-4 border border-green-200">
                    <p class="text-gray-600 text-sm">Saldo Total</p>
                    <p class="text-3xl font-bold text-green-600" id="cashier-total">R$ {{ number_format($total, 2, ',', '.') }}</p>
               </div>
               <div class="bg-blue-50 rounded-xl p-4 border border-blue-200">
                    <p class="text-gray-600 text-sm">Vendas do Dia</p>
                    <p class="text-3xl font-bold text-blue-600" id="cashier-daily">R$ {{ number_format($totalDia ?? 0, 2, ',', '.') }}</p>
               </div>
               <div class="bg-purple-50 rounded-xl p-4 border border-purple-200">
                    <p class="text-gray-600 text-sm">Nº de Transações</p>
                    <p class="text-3xl font-bold text-purple-600" id="cashier-count">{{ $count }}</p>
               </div>
          </div>
          <div class="bg-white rounded-2xl p-6 shadow-md">
               <h3 class="font-semibold mb-4 text-gray-700">Registrar Nova Venda</h3>
               <div class="grid md:grid-cols-2 gap-4 mb-6">
                    <div>
                         <label class="block text-sm font-medium mb-2 text-gray-700">Tipo Cliente *</label> 
                         <select id="cashier-delivery-type" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model.live="tipo_cliente">
                              <option class="text-gray-700" value="Existente">Cliente existente</option> 
                              <option class="text-gray-700" value="NaoExistente">Cliente não existente</option> 
                         </select>
                    </div>
                    @if($tipo_cliente === 'NaoExistente')
                         <div>
                              <label class="block text-sm font-medium mb-2 text-gray-700">Cliente *</label> 
                              <input id="cashier-client-name" type="text" placeholder="Nome do cliente" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model="cliente">
                         </div>
                    @else
                         <div>
                              <label class="block text-sm font-medium mb-2 text-gray-700">Clientes *</label> 
                              <select id="cashier-client" name="cliente_id" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model.live="cliente_id"> 
                                   <option value="">Selecione um cliente</option> 
                                   @foreach($clientes as $cliente)
                                        <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
                                   @endforeach 
                              </select>
                         </div>
                    @endif
                    <div>
                         <label class="block text-sm font-medium mb-2 text-gray-700">Telefone</label> 
                         <input id="cashier-client-phone" type="tel" placeholder="(11) 9999-9999" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model="telefone">
                    </div>
                    <div>
                         <label class="block text-sm font-medium mb-2 text-gray-700">Produto *</label>
                         <div class="flex gap-2">
                              <select id="cashier-product" class="flex-1 px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model="produto_id">
                                   <option value="">Selecione um produto</option>
                                   @foreach($produtos as $produto)
                                        <option value="{{ $produto->id }}">{{ $produto->nome }}</option>
                                   @endforeach
                              </select>
                              <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg" wire:click.prevent="adicionarAoCarrinho">Adicionar</button>
                         </div>
                    </div>
                    <div>
                         <label class="block text-sm font-medium mb-2 text-gray-700">Quantidade *</label> 
                         <input id="cashier-quantity" type="number" placeholder="1" min="1" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model="quantidade">
                    </div>
                    <div>
                         <label class="block text-sm font-medium mb-2 text-gray-700">Tipo de Consumo *</label> 
                         <select id="cashier-delivery-type" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model.live="tipo_consumo">
                              <option class="text-gray-700" value="No Local">🏪 No Local</option> 
                              <option class="text-gray-700" value="Entrega">🚚 Entrega</option> 
                         </select>
                    </div>
                    @if($tipo_consumo === 'Entrega')
                         <div id="delivery-date-field">
                              <label class="block text-sm font-medium mb-2 text-gray-700">Data da Entrega *</label> 
                              <input id="cashier-delivery-date" type="date" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model="data_entrega">
                         </div>
                    @endif
                    <div>
                         <label class="block text-sm font-medium mb-2 text-gray-700">Forma de Pagamento</label> 
                         <select id="cashier-payment" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model="forma_pagamento"> 
                              <option class="text-gray-700" value="Dinheiro">💵 Dinheiro</option> 
                              <option class="text-gray-700" value="Débito">🏧 Débito</option> 
                              <option class="text-gray-700" value="Crédito">💳 Crédito</option> 
                              <option class="text-gray-700" value="PIX">📱 PIX</option> 
                              <option class="text-gray-700" value="Boleto">🧾 Boleto</option>
                         </select>
                    </div>
                    <div class="md:col-span-2">
                         <label class="block text-sm font-medium mb-2 text-gray-700">Observações</label> 
                         <textarea id="cashier-notes" placeholder="Ex.: Sem açúcar, sem leite, etc" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" rows="2" wire:model="observacao"></textarea>
                    </div>
                    {{-- TABELA DO CARRINHO --}}
                    <div class="md:col-span-2 mt-6 overflow-x-auto">
                         <table class="w-full border border-slate-200">
                              <thead class="bg-slate-50">
                                   <tr>
                                        <th class="px-4 py-2 text-left text-slate-700 font-medium">Produto</th>
                                        <th class="px-4 py-2 text-left text-slate-700 font-medium">Preço</th>
                                        <th class="px-4 py-2 text-left text-slate-700 font-medium">Quantidade</th>
                                        <th class="px-4 py-2 text-center text-slate-700 font-medium">Excluir</th>
                                   </tr>
                              </thead>
                              <tbody>
                                   @forelse($carrinho as $index => $item)
                                        <tr class="border-t">
                                             <td class="px-4 py-2 text-gray-700">{{ $item['produto_nome'] }}</td>
                                             <td class="px-4 py-2 text-gray-700">R$ {{ number_format($item['preco'], 2, ',', '.') }}</td>
                                             <td class="px-4 py-2 text-gray-700">{{ $item['quantidade'] }}</td>
                                             <td class="px-4 py-2 text-center">
                                                  <button type="button" wire:click.prevent="removerDoCarrinho({{ $index }})" class="text-red-600 hover:text-red-800">Excluir</button>
                                             </td>
                                        </tr>
                                   @empty
                                        <tr>
                                             <td colspan="5" class="text-center py-4 text-slate-500">
                                                  Nenhum produto adicionado
                                             </td>
                                        </tr>
                                   @endforelse
                              </tbody>
                         </table>
                    </div>
                    <div>
                         <label class="block text-sm font-medium mb-2 text-gray-700">Total (R$) *</label> 
                         <input id="cashier-amount" type="number" placeholder="0.00" step="0.01" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model="valor">
                    </div>
               </div>
               <button id="cashier-add-btn" type="button" class="w-full bg-slate-600 hover:bg-slate-700 text-white py-3 rounded-lg font-semibold focus-ring transition" wire:click="registrarVenda"> ➕ Registrar Venda </button>
          </div>
          <h3 class="text-xl font-bold mt-6 text-gray-700">Vendas Registradas</h3>

          <div id="cashier-list" class="space-y-3">
               <!-- Vendas registradas -->
               @foreach($vendas as $venda)
                    @php
                         $border = ($venda->tipo_consumo ?? '') === 'Entrega' ? 'border-blue-400' : 'border-green-400';
                         $payment = $venda->forma_pagamento ?? '';
                         $paymentLabel = $payment;
                         $paymentIcon = '💵';
                         if(stripos($payment, 'pix') !== false) { $paymentIcon = '📱'; }
                         elseif(stripos($payment, 'débito') !== false) { $paymentIcon = '🏧'; }
                         elseif(stripos($payment, 'crédito') !== false) { $paymentIcon = '💳'; }
                    @endphp

                    <div class="bg-white rounded-xl p-4 shadow-md border-l-4 {{ $border }}">
                         <div class="grid md:grid-cols-4 gap-4 items-start">
                              <div>
                                   <p class="text-xs text-gray-500">CLIENTE</p>
                                   <p class="font-bold text-gray-700">{{ $venda->cliente->nome ?? '' }}</p>
                                   @if(!empty($venda->telefone))
                                        <p class="text-xs text-gray-500">{{ $venda->telefone }}</p>
                                   @endif
                              </div>
                              <div>
                                   <p class="text-xs text-gray-500">PRODUTO</p>
                                   <p class="font-bold text-gray-700">{{ $venda->produto->nome ?? '' }}</p>
                                   <p class="text-xs text-gray-500">Qt: {{ $venda->quantidade ?? 1 }}x</p>
                              </div>
                              <div>
                                   <p class="text-xs text-gray-500">TIPO</p>
                                   <p class="font-bold text-gray-700">{{ $venda->tipo_consumo ?? '' }} <span class="block text-xs text-gray-500">{{ $paymentIcon }} {{ $paymentLabel }}</span></p>
                              </div>
                              <div class="text-right">
                                   <p class="text-xs text-gray-500">VALOR</p>
                                   <p class="font-bold text-2xl text-gray-700">R$ {{ number_format($venda->total_valor ?? 0, 2, ',', '.') }}</p>
                                   <p class="text-sm text-gray-500 mt-2">{{ $venda->data_venda ?? '' }}</p>
                                   <div class="mt-2"><a href="#" wire:click.prevent="removerVenda({{ $loop->index }})" class="text-red-500 text-sm">✕ Remover</a></div>
                              </div>
                         </div>
                         @if(!empty($venda->observacao))
                              <div class="mt-3 text-sm text-gray-600"><span class="text-gray-700">📝</span> Obs: {{ $venda->observacao }}</div>
                         @endif
                    </div>
               @endforeach
          </div>
          @if(count($vendas) === 0)
               <div id="cashier-empty" class="bg-white rounded-xl p-8 text-center text-gray-500">
                    <p class="text-lg">Nenhuma venda registrada.</p>
               </div>
          @endif
     </div>
</div>