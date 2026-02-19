<!-- PÁGINA CARGOS -->
<div id="roles" class="page-container active flex-col gap-4 p-4 sm:p-6 max-w-7xl mx-auto w-full fade-in">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-700">Gestão de Cargos</h2>
        <button id="toggle-role-form" type="button" class="px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white rounded-lg font-semibold transition" wire:click="cadastrar"> ➕ Novo Cargo </button>
    </div>
    <!-- Mensagem de Flash -->
    @if (session()->has('message'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('message') }}
        </div>
    @endif
    <div id="role-form-container" class="{{ $formShow ? '' : 'hidden' }} bg-white rounded-2xl p-6 shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold text-lg text-gray-700" id="role-form-title">{{ $formAcao == 'editar' ? 'Editar' : 'Cadastrar' }} Cargo</h3>
        </div>
        <div class="grid md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Nome do Cargo *</label> 
                <input id="role-name" type="text" placeholder="Ex.: Confeiteiro" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model="nome">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Salário Inicial (R$)</label> 
                <input id="role-salary" type="number" placeholder="0.00" step="0.01" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model="salario_inicial">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2 text-gray-700">Descrição</label> 
                <textarea id="role-description" placeholder="Descreva as responsabilidades..." class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" rows="3" wire:model="descricao"></textarea>
            </div>
        </div>
        <div class="flex gap-3">
            <button id="add-role-btn" type="button" class="flex-1 bg-slate-600 hover:bg-slate-700 text-white py-2 rounded-lg font-semibold focus-ring transition" wire:click="salvar"> ✓ Salvar Cargo </button> 
            <button id="cancel-role-btn" type="button" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 rounded-lg font-semibold focus-ring transition" wire:click="cancelar"> Cancelar </button>
        </div>
        <input type="hidden" id="role-edit-id" value="">
    </div>
    <h3 class="text-xl font-bold text-gray-700">Cargos Cadastrados</h3>
    <div id="roles-list" class="grid md:grid-cols-2 gap-4">
        <!-- Lista de cargos -->
        @foreach($cargos as $cargo)
            <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-blue-400">
                <div class="mb-2">
                    <h4 class="font-semibold text-lg text-gray-700">{{ $cargo->nome }}</h4>
                    <p class="text-xs text-slate-400">Salário Base</p>
                    <div class="text-2xl font-bold text-slate-800 mt-1">R$ {{ number_format($cargo->salario_inicial ?? 0, 2, ',', '.') }}</div>
                </div>

                <div class="mt-4 bg-slate-50 p-3 rounded text-slate-600">{{ $cargo->descricao }}</div>

                <div class="mt-4 grid grid-cols-2 gap-4">
                    <button id="edit-role-btn-{{ $cargo->id }}" type="button" class="w-full px-4 py-3 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg font-medium flex items-center justify-center gap-2" wire:click.prevent="editar({{ $cargo->id }})">✏️ Editar</button>
                    <button id="delete-role-btn-{{ $cargo->id }}" type="button" class="w-full px-4 py-3 bg-red-50 hover:bg-red-100 text-red-700 rounded-lg font-medium flex items-center justify-center gap-2" wire:click.prevent="$set('showDeleteModal', true) || $set('editingId', {{ $cargo->id }})">✕ Remover</button>
                </div>
            </div>
        @endforeach
    </div>
    @if(count($cargos) === 0)
        <div id="roles-empty" class="bg-white rounded-xl p-8 text-center text-gray-500">
            <p class="text-lg">Nenhum cargo cadastrado.</p>
        </div>
    @endif
</div>