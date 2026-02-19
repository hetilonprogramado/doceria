<!-- PÁGINA CATEGORIAS -->
<div id="categories" class="page-container active flex-col gap-4 p-4 sm:p-6 max-w-7xl mx-auto w-full fade-in">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-700">Gestão de Categorias</h2>
        <button wire:click="cadastrar" id="toggle-category-form" type="button" class="px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white rounded-lg font-semibold transition"> ➕ Nova Categoria </button>
    </div>
    <!-- Mensagem de Flash -->
    @if (session()->has('message'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('message') }}
        </div>
    @endif
    <div id="category-form-container" class="bg-white rounded-2xl p-6 shadow-md {{ $formShow ? '' : 'hidden' }}">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold text-lg text-gray-700" id="category-form-title">{{ $formAcao == 'editar' ? 'Editar' : 'Cadastrar' }} Categoria</h3>
        </div>
        <div class="grid md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Nome da Categoria *</label> 
                <input id="category-name" type="text" placeholder="Ex.: Bolos" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model="nome">
            </div>
            <!-- <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Emoji / Ícone</label> 
                <input id="category-icon" type="text" placeholder="Ex.: 🎂" maxlength="2" class="w-full px-3 py-2 border rounded-lg focus-ring">
            </div> -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2 text-gray-700">Descrição</label> 
                <textarea id="category-description" placeholder="Descreva a categoria..." class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" rows="2" wire:model="descricao"></textarea>
            </div>
        </div>
        <div class="flex gap-3">
            <button id="add-category-btn" type="button" class="flex-1 bg-slate-600 hover:bg-slate-700 text-white py-2 rounded-lg font-semibold focus-ring transition" wire:click="salvar"> ✓ Salvar Categoria </button> 
            <button id="cancel-category-btn" type="button" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 rounded-lg font-semibold focus-ring transition" wire:click="cancelar"> Cancelar </button>
        </div>
        <input type="hidden" id="category-edit-id" value="">
    </div>
    <h3 class="text-xl font-bold text-gray-700">Categorias Cadastradas</h3>
    <div id="categories-list" class="grid md:grid-cols-3 gap-4">
        <!-- Lista de categorias -->
        @foreach($categorias as $categoria)
            @php
                $icon = '🍰';
                $name = strtolower($categoria->nome ?? '');
                if (str_contains($name, 'bolo') || str_contains($name, 'bolos')) $icon = '🎂';
                elseif (str_contains($name, 'cupcake')) $icon = '🧁';
                elseif (str_contains($name, 'brigadeiro')) $icon = '🍫';
                elseif (str_contains($name, 'torta') || str_contains($name, 'tortas')) $icon = '🥧';
                elseif (str_contains($name, 'docinho') || str_contains($name, 'docinhos')) $icon = '🍬';
            @endphp

            <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-blue-400">
                <div class="flex flex-col items-center mb-2">
                    <div class="text-4xl mb-3">{{ $icon }}</div>
                    <h4 class="font-semibold text-lg text-gray-700 text-center">{{ $categoria->nome }}</h4>
                </div>

                <div class="mt-4 bg-slate-50 p-3 rounded text-slate-600 text-center">{{ $categoria->descricao }}</div>

                <div class="mt-4 grid grid-cols-2 gap-4">
                    <button id="edit-category-btn-{{ $categoria->id }}" type="button" class="w-full px-4 py-3 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg font-medium flex items-center justify-center gap-2" wire:click.prevent="editar({{ $categoria->id }})">✏️ Editar</button>
                    <button id="delete-category-btn-{{ $categoria->id }}" type="button" class="w-full px-4 py-3 bg-red-50 hover:bg-red-100 text-red-700 rounded-lg font-medium flex items-center justify-center gap-2" wire:click.prevent="$set('showDeleteModal', true) || $set('editingId', {{ $categoria->id }})">✕ Remover</button>
                </div>
            </div>
        @endforeach
    </div>
    @if(count($categorias) === 0)
        <div id="categories-empty" class="bg-white rounded-xl p-8 text-center text-gray-500">
            <p class="text-lg">Nenhuma categoria cadastrada.</p>
        </div>
    @endif
</div>