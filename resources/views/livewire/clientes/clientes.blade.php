<!-- PÁGINA CLIENTES -->
<div id="customers" class="page-container active flex-col gap-4 p-4 sm:p-6 max-w-7xl mx-auto w-full fade-in">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-700">Gestão de Clientes</h2>
        <button wire:click="cadastrar" id="toggle-customer-form" type="button" class="px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white rounded-lg font-semibold transition"> ➕ Novo Cliente </button>
    </div>
    @if (session()->has('message'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('message') }}
        </div>
    @endif
    <div id="customer-form-container" class="{{ ($formShow ?? false) ? '' : 'hidden' }} bg-white rounded-2xl p-6 shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold text-lg text-gray-700" id="customer-form-title">{{ ($formAcao ?? '') == 'editar' ? 'Editar' : 'Cadastrar' }} Cliente</h3>
        </div>
        <div class="grid md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Nome *</label> 
                <input id="customer-name" type="text" placeholder="Ex.: Maria Silva" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model="nome" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">CPF *</label>
                <input id="customer-cpf" type="text" placeholder="Ex.: 123.456.789-00" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model.defer="cpf">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Telefone *</label> 
                <input id="customer-phone" type="tel" placeholder="(11) 98765-4321" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model.defer="phone">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Endereço *</label> 
                <input id="customer-address" type="text" placeholder="Ex.: Rua das Flores, 123" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model.defer="address">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Data de Nascimento</label> 
                <input id="customer-birth-date" type="date" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model.defer="data_nasc">
            </div>
            <!-- prospeccao será preenchida automaticamente no servidor -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2 text-gray-700">Observações</label> 
                <textarea id="customer-notes" placeholder="Notas adicionais..." class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" rows="2" wire:model="observacao"></textarea>
            </div>
        </div>
        <div class="flex gap-3">
            <button wire:click="salvar" id="add-customer-btn" type="button" class="flex-1 bg-slate-600 hover:bg-slate-700 text-white py-2 rounded-lg font-semibold focus-ring transition"> ✓ Salvar Cliente </button> 
            <button id="cancel-customer-btn" type="button" wire:click="cancelar" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 rounded-lg font-semibold focus-ring transition"> Cancelar </button>
        </div>
        <input type="hidden" id="customer-edit-id" value="{{ $editingId ?? '' }}">
    </div>
    <h3 class="text-xl font-bold text-gray-700">Clientes Cadastrados</h3>
    <div id="customers-list" class="space-y-3">
        <!-- Lista de clientes (estilo cartão refinado) -->
        @foreach($clients as $client)
            <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-blue-400">
                <div class="grid md:grid-cols-4 gap-6 items-start">
                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase">Nome</p>
                        <h4 class="font-bold text-lg text-slate-800">{{ $client->nome }}</h4>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase">Telefone</p>
                        <p class="font-bold text-sm text-slate-800">{{ $client->phone }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-semibold uppercase">Endereço</p>
                        <p class="font-bold text-sm text-slate-800">{{ $client->address }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-slate-400 font-semibold uppercase">Data Nasc.</p>
                        <p class="font-bold text-sm text-slate-800">{{ !empty($client->data_nasc) ? \Carbon\Carbon::parse($client->data_nasc)->format('d/m/Y') : 'Não informado' }}</p>
                    </div>
                </div>

                <div class="mt-4 flex items-start gap-4">
                    <div class="flex-shrink-0">
                        @if(!empty($client->categoria))
                            @if(strtolower($client->categoria) === 'vip')
                                <span class="inline-flex items-center gap-2 bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm">👑 VIP</span>
                            @elseif(strtolower($client->categoria) === 'habitual')
                                <span class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-sm">⭐ Habitual</span>
                            @elseif(strtolower($client->categoria) === 'novo')
                                <span class="inline-flex items-center gap-2 bg-green-50 text-green-700 px-3 py-1 rounded-full text-sm">🆕 Novo</span>
                            @else
                                <span class="inline-flex items-center gap-2 bg-slate-50 text-slate-700 px-3 py-1 rounded-full text-sm">Regular</span>
                            @endif
                        @endif

                        @if(!empty($client->prospeccao))
                            <div class="mt-2 text-xs text-slate-500">Prospecção: {{ \Carbon\Carbon::parse($client->prospeccao)->format('d/m/Y') }}</div>
                        @endif
                    </div>
                    <div class="flex-1">
                        @if(!empty($client->observacao))
                            <p class="text-sm text-slate-600">📝 {{ $client->observacao }}</p>
                        @else
                            <p class="text-sm text-slate-400">&nbsp;</p>
                        @endif
                    </div>
                </div>

                <div class="mt-5">
                    <hr class="border-slate-100">
                </div>

                <div class="mt-4 grid grid-cols-2 gap-4">
                    <button wire:click.prevent="editar({{ $client->id }})" class="w-full px-4 py-3 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg font-medium flex items-center justify-center gap-2">✏️ Editar</button>
                    <button wire:click.prevent="confirmarExclusao({{ $client->id }})" class="w-full px-4 py-3 bg-red-50 hover:bg-red-100 text-red-700 rounded-lg font-medium flex items-center justify-center gap-2">✕ Remover</button>
                </div>
            </div>
        @endforeach
    </div>
    @if(count($clients) === 0)
        <div id="customers-empty" class="bg-white rounded-xl p-8 text-center text-gray-500">
            <p class="text-lg">Nenhum cliente cadastrado.</p>
        </div>
    @endif
</div>