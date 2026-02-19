<!-- PÁGINA FORNECEDORES -->
<div id="suppliers" class="page-container active flex-col gap-4 p-4 sm:p-6 max-w-7xl mx-auto w-full fade-in">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-700">Gerenciamento de Fornecedores</h2>
        <button wire:click="cadastrar" id="toggle-supplier-form" type="button" class="px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white rounded-lg font-semibold transition"> ➕ Novo Fornecedor </button>
    </div>
    <!-- Mensagem de Flash -->
    @if (session()->has('message'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('message') }}
        </div>
    @endif
    <div id="supplier-form-container" class="{{ $formShow ? '' : 'hidden' }} bg-white rounded-2xl p-6 shadow-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold text-lg text-gray-700" id="supplier-form-title">{{ $formAcao == 'editar' ? 'Editar' : 'Cadastrar' }} Fornecedor</h3>
            <!-- <button id="close-supplier-form" type="button" class="text-gray-500 hover:text-gray-700 text-2xl">✕</button> -->
        </div>
        <div class="grid md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Nome da Empresa *</label> 
                <input wire:model="nome" id="supplier-name" type="text" placeholder="Ex.: Distribuidora XYZ" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">CNPJ</label> 
                <input wire:model="cnpj" id="supplier-cnpj" type="text" placeholder="00.000.000/0000-00" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Contato *</label> 
                <input wire:model="contato" id="supplier-contact" type="text" placeholder="Nome do contato" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Telefone *</label> 
                <input wire:model="phone" id="supplier-phone" type="tel" placeholder="(11) 9999-9999" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Endereço</label> 
                <input wire:model="address" id="supplier-address" type="text" placeholder="Rua, Número, Bairro, Cidade, Estado" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Email</label> 
                <input wire:model="email" id="supplier-email" type="email" placeholder="contato@empresa.com" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Tipo de Insumo *</label> 
                <input wire:model="tipo_insumo" id="supplier-type" type="text" placeholder="Ex.: Farinha, Ovos, Chocolate, etc" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700">
            </div>
        </div>
        <div class="flex gap-3">
            <button wire:click="salvar" id="add-supplier-btn" type="button" class="flex-1 bg-slate-600 hover:bg-slate-700 text-white py-2 rounded-lg font-semibold focus-ring transition"> ✓ Salvar Fornecedor </button> 
            <button wire:click="cancelar" id="cancel-supplier-btn" type="button" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 rounded-lg font-semibold focus-ring transition"> Cancelar </button>
        </div>
        <input type="hidden" id="supplier-edit-id" value="">
    </div>
    <h3 class="text-xl font-bold text-gray-700">Fornecedores</h3>
        <div id="suppliers-list" class="grid gap-4">
            <!-- Lista de fornecedores -->
            @foreach($fornecedores as $fornecedor)
                <div class="bg-white rounded-xl p-4 shadow-md">
                    <div class="mb-2">
                        <h4 class="font-semibold text-lg text-gray-700">{{ $fornecedor->nome }}</h4>
                    </div>

                    <div class="grid md:grid-cols-3 gap-6 items-start">
                        <div>
                            <p class="text-sm text-gray-600">Contato<br><span class="font-semibold text-gray-800">{{ $fornecedor->contato }}</span></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Insumo<br><span class="font-semibold text-gray-800">{{ $fornecedor->tipo_insumo }}</span></p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Telefone<br><span class="font-semibold text-gray-800">{{ $fornecedor->phone }}</span></p>
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-3">
                        <button wire:click="editar({{ $fornecedor->id }})" type="button" class="w-full flex items-center justify-center gap-2 bg-blue-100 hover:bg-blue-200 text-blue-700 py-3 rounded-lg font-semibold">
                            ✏️ Editar
                        </button>

                        <button wire:click="deletar({{ $fornecedor->id }})" type="button" class="w-full flex items-center justify-center gap-2 bg-red-100 hover:bg-red-200 text-red-700 py-3 rounded-lg font-semibold">
                            ✕ Remover
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
        @if($fornecedores->isEmpty())
            <div id="suppliers-empty" class="bg-white rounded-xl p-8 text-center text-gray-500">
                <p class="text-lg">Nenhum fornecedor cadastrado.</p>
            </div>
        @endif
</div>