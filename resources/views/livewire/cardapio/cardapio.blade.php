<!-- PÁGINA CARDÁPIO -->
<div id="menu" class="page-container active flex-col gap-4 p-4 sm:p-6 max-w-7xl mx-auto w-full fade-in">
   <h2 class="text-2xl text-gray-700 font-bold">Cardápio</h2>
   <div id="menu-list" class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
      <!-- Itens preenchidos dinamicamente -->
      @foreach($produtos as $produto)
         <div class="bg-white rounded-xl p-4 shadow-md">
            <h3 class="font-bold text-lg text-amber-700">{{ $produto->nome }}</h3>
            <p class="text-xs text-gray-500 mb-2">{{ $produto->categoria }}</p>
            @if(!empty($produto->descricao))
               <p class="text-sm text-gray-700 mb-4">{{ Str::limit($produto->descricao, 160) }}</p>
            @endif

            <div class="bg-slate-100 rounded-lg p-3 flex items-center justify-between mb-3">
               <span class="font-bold text-lg text-slate-700">R$ {{ number_format($produto->preco ?? 0, 2, ',', '.') }}</span>
               <span class="text-2xl">🧁</span>
            </div>

            <button wire:click="entrarReceita({{ $produto->id }})" type="button" class="w-full px-4 py-2 bg-slate-700 hover:bg-slate-800 text-white rounded-md font-semibold">📖 Ver Receita</button>
         </div>
      @endforeach
   </div>
   @if($produtos->isEmpty())
      <div id="menu-empty" class="bg-white rounded-xl p-8 text-center text-gray-500">
         <p class="text-lg">📦 Nenhum produto cadastrado ainda. Acesse a página de Produtos para adicionar itens.</p>
      </div>
   @endif

   @include('livewire.components.modal-receita')

</div>