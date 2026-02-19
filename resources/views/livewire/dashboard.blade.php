<!-- PÁGINA INÍCIO -->
<div id="home" class="page-container active flex-col gap-6 p-4 sm:p-6 max-w-7xl mx-auto w-full fade-in">
     <div class="bg-white rounded-2xl p-6 shadow-md">
          <h2 class="text-gray-700 text-2xl font-bold mb-4">Bem-vindo ao Sistema de Doceria</h2>
          <p class="text-gray-700 mb-4">Utilize o menu superior para gerenciar sua doceria:</p>
          <ul class="grid md:grid-cols-2 gap-4 text-sm">
               <li class="flex gap-3">
                    <span class="text-xl">💰</span>
                    <div class="text-gray-700">
                         <strong>Caixa:</strong> Registre vendas com opção de consumo no local ou entrega.
                    </div>
               </li>
               <li class="flex gap-3">
                    <span class="text-xl">📦</span>
                    <div class="text-gray-700">
                         <strong>Pedidos:</strong> Gerenciador de pedidos do caixa com status de preparação.
                    </div>
               </li>
               <li class="flex gap-3">
                    <span class="text-xl">🚚</span>
                    <div class="text-gray-700">
                         <strong>Entregas:</strong> Visualize todos os pedidos agendados para entrega.
                    </div>
               </li>
               <li class="flex gap-3">
                    <span class="text-xl">📋</span>
                    <div class="text-gray-700">
                         <strong>Cardápio:</strong> Visualize todos os itens com suas receitas.
                    </div>
               </li>
               <li class="flex gap-3">
                    <span class="text-xl">🛍️</span>
                    <div class="text-gray-700">
                         <strong>Produtos:</strong> Cadastre e gerencie itens do cardápio.
                    </div>
               </li>
               <li class="flex gap-3">
                    <span class="text-xl">👥</span>
                    <div class="text-gray-700">
                         <strong>Funcionários:</strong> Gerencie colaboradores e salários.
                    </div>
               </li>
          </ul>
     </div>
     <div class="grid md:grid-cols-4 gap-4">
          <div class="bg-white rounded-xl p-4 shadow text-center">
               <p class="text-3xl font-bold text-amber-600" id="stats-products">{{ $totalProdutos ?? 0 }}</p>
               <p class="text-gray-600 text-sm">Produtos</p>
          </div>
          <div class="bg-white rounded-xl p-4 shadow text-center">
               <p class="text-3xl font-bold text-orange-600" id="stats-orders">{{ $totalPedidos ?? 0 }}</p>
               <p class="text-gray-600 text-sm">Pedidos</p>
          </div>
          <div class="bg-white rounded-xl p-4 shadow text-center">
               <p class="text-3xl font-bold text-blue-600"     id="stats-delivering">{{ $totalEntregas ?? 0 }}</p>
               <p class="text-gray-600 text-sm">Para Entregar</p>
          </div>
          <div class="bg-white rounded-xl p-4 shadow text-center">
               <p class="text-3xl font-bold text-purple-600" id="stats-employees">{{ $totalFuncionarios ?? 0 }}</p>
               <p class="text-gray-600 text-sm">Funcionários</p>
          </div>
     </div>
</div>