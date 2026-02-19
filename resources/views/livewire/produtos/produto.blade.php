<!-- PÁGINA PRODUTOS/CARDÁPIO (Gerenciamento) -->
<div id="products" class="page-container active flex-col gap-4 p-4 sm:p-6 max-w-7xl mx-auto w-full fade-in">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-700">Produtos</h2>
        <button wire:click="cadastrar" id="toggle-product-form" type="button" class="px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white rounded-lg font-semibold transition"> ➕ Novo Produto </button>
    </div>
    <!-- Mensagem de Flash -->
    @if (session()->has('message'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('message') }}
        </div>
    @endif
    <div id="product-form-container" class="bg-white rounded-2xl p-6 shadow-md {{ $formShow ? '' : 'hidden' }}">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold text-lg text-gray-700" id="product-form-title">{{ $formAcao == 'editar' ? 'Editar' : 'Cadastrar' }} Produto</h3>
            <!-- <button id="close-product-form" type="button" class="text-gray-500 hover:text-gray-700 text-2xl">✕</button> -->
        </div>
        <div class="grid md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Nome *</label> 
                <input wire:model="nome" id="product-name" type="text" placeholder="Ex.: Bolo de Chocolate" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Codigo *</label> 
                <input wire:model="codigo" id="product-code" type="text" placeholder="Ex.: 12345" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Categoria *</label> 
                <select wire:model="categoria" id="product-category" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700"> 
                    <option class="text-gray-700" value="">Selecione</option> 
                    <option class="text-gray-700" value="Bolos">Bolos</option> 
                    <option class="text-gray-700" value="Cupcakes">Cupcakes</option> 
                    <option class="text-gray-700" value="Docinhos">Docinhos</option> 
                    <option class="text-gray-700" value="Tortas">Tortas</option> 
                    <option class="text-gray-700" value="Pavês">Pavês</option> 
                    <option class="text-gray-700" value="Brigadeiros">Brigadeiros</option> 
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Estoque *</label> 
                <input wire:model="estoque" id="product-stock" type="number" placeholder="0" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Preço (R$) *</label> 
                <input wire:model="preco" id="product-price" type="number" placeholder="0.00" step="0.01" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Fornecedor</label> 
                <select wire:model="fornecedor_id" id="product-supplier" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700"> 
                    <option class="text-gray-700" value="">Nenhum</option>
                    @foreach($fornecedores as $fornecedor)
                        <option class="text-gray-700" value="{{ $fornecedor->id }}">{{ $fornecedor->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2 text-gray-700">Descrição</label> 
                <textarea wire:model="descricao" id="product-description" placeholder="Ex.: Bolo cremoso com cobertura de calda de chocolate" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" rows="3"></textarea>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2 text-gray-700">Modo de Preparo</label> 
                <textarea wire:model="modo_de_preparo" id="product-recipe" placeholder="Descreva o passo a passo..." class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" rows="3"></textarea>
            </div>
            <div class="md:col-span-2">
                <label class="flex items-center gap-2"> 
                    <input wire:model="disponivel" id="product-available" type="checkbox" checked class="w-4 h-4 focus-ring text-gray-700"> 
                    <span class="text-sm font-medium text-gray-700">Disponível</span> 
                </label>
            </div>
        </div>
        <div class="flex gap-3">
            <button wire:click="salvar" id="add-product-btn" type="button" class="flex-1 bg-slate-600 hover:bg-slate-700 text-white py-2 rounded-lg font-semibold focus-ring transition"> ✓ Salvar Produto </button> 
            <button wire:click="cancelar" id="cancel-product-btn" type="button" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 rounded-lg font-semibold focus-ring transition"> Cancelar </button>
        </div>
        <input type="hidden" id="product-edit-id" value="">
    </div>
    <h3 class="text-xl font-bold text-gray-700">Produtos Cadastrados</h3>
    <div id="products-list" class="space-y-3">
        <!-- Lista de produtos -->
        @foreach($produtos as $produto)
            <div class="bg-white rounded-xl p-4 shadow-md flex items-center justify-between gap-4">
                <div class="flex-1">
                    <h4 class="font-semibold text-lg text-gray-700">{{ $produto->nome }}</h4>
                    <p class="text-sm text-gray-500">{{ $produto->categoria }}</p>
                    @if(!empty($produto->descricao))
                        <p class="text-sm text-gray-500 mt-2 line-clamp-2">{{ Str::limit($produto->descricao, 120) }}</p>
                    @endif
                    <span class="text-2xl font-bold text-slate-700">R$ {{ number_format($produto->preco ?? 0, 2, ',', '.') }}</span>
                    @if($produto->disponivel)
                        <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">✓ Disponível</span>
                    @else
                        <span class="inline-block bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">✕ Indisponível</span>
                    @endif
                </div>
                <div class="flex flex-col items-end gap-3">
                    <div class="flex flex-col items-end gap-2">
                        <button wire:click="editar({{ $produto->id }})" class="px-3 py-1 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 text-sm font-medium">✏️ Editar</button>
                        <button wire:click="deletar({{ $produto->id }})" class="px-3 py-1 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 text-sm font-medium">✕ Remover</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @if ($produtos->isEmpty())
        <div id="products-empty" class="bg-white rounded-xl p-8 text-center text-gray-500">
            <p class="text-lg">Nenhum produto cadastrado. Adicione um acima!</p>
        </div>
    @endif
</div>