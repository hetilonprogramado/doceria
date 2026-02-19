<!-- Modal de receita (renderiza quando $receita for true) -->
@if(!empty($receita) && !empty($receitaProduct))
  <div id="recipe-modal" class="fixed inset-0 bg-black/50 z-40 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl p-6 max-w-2xl w-full shadow-xl max-h-screen overflow-auto">
      <div class="flex justify-between items-start mb-4">
        <div>
          <h3 id="recipe-title" class="font-bold text-2xl text-gray-700">{{ $receitaProduct->nome }}</h3>
        </div>
      </div>

      <div class="grid md:grid-cols-2 gap-6 mb-6">
        <div>
          <p class="text-sm text-gray-600 mb-1">Categoria</p>
          <p id="recipe-category" class="text-gray-700">{{ $receitaProduct->categoria }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-600 mb-1">Preço</p>
          <p id="recipe-price" class="font-bold text-lg text-slate-600">R$ {{ number_format($receitaProduct->preco ?? 0, 2, ',', '.') }}</p>
        </div>
      </div>

      <div class="mb-6">
        <h4 class="font-semibold mb-2 text-gray-600">Descrição</h4>
        <p id="recipe-description" class="text-gray-700">{{ $receitaProduct->descricao }}</p>
      </div>

      <div class="mb-6">
        <h4 class="font-semibold mb-2 text-gray-600">Modo de Preparo</h4>
        <p id="recipe-text" class="text-gray-700 whitespace-pre-wrap">{{ $receitaProduct->modo_preparo }}</p>
      </div>

      <button wire:click="cancelarReceita" id="recipe-close-btn" type="button" class="w-full px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg transition text-gray-700"> Fechar </button>
    </div>
  </div>
@endif