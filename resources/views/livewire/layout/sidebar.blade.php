<!-- NAVEGAÇÃO -->
<nav class="bg-gradient-to-r from-slate-600 to-slate-700 text-white shadow-lg sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between gap-4">
        <div class="flex items-center gap-2"><span class="text-2xl">🧁</span>
            <h1 id="app-title" class="font-bold text-lg">Doceria Encanto</h1>
            <span id="user-info" class="text-sm text-white/70 ml-4">{{ auth()->user()->name ?? '' }}</span>
        </div>
        <div class="flex flex-wrap gap-2 justify-center">
            <a href="{{ route('dashboard') }}" class="nav-btn px-3 py-2 rounded-lg hover:bg-white/20 text-sm font-medium transition"> 🏠 Início </a>
            <a href="{{ route('cardapios') }}" class="nav-btn px-3 py-2 rounded-lg hover:bg-white/20 text-sm font-medium transition"> 📋 Cardápio </a>
            <a href="{{ route('caixa') }}" class="nav-btn px-3 py-2 rounded-lg hover:bg-white/20 text-sm font-medium transition"> 💰 Caixa </a>
            <a href="{{ route('pedidos') }}" class="nav-btn px-3 py-2 rounded-lg hover:bg-white/20 text-sm font-medium transition"> 📦 Pedidos </a>
            <a href="{{ route('entregas') }}" class="nav-btn px-3 py-2 rounded-lg hover:bg-white/20 text-sm font-medium transition"> 🚚 Entregas </a>
            <a href="{{ route('produtos') }}" class="nav-btn px-3 py-2 rounded-lg hover:bg-white/20 text-sm font-medium transition"> 🛍️ Produtos </a>
            <a href="{{ route('funcionarios') }}" class="nav-btn px-3 py-2 rounded-lg hover:bg-white/20 text-sm font-medium transition"> 👥 Funcionários </a>
            <a href="{{ route('fornecedores') }}" class="nav-btn px-3 py-2 rounded-lg hover:bg-white/20 text-sm font-medium transition"> 🚚 Fornecedores </a>
            <a href="{{ route('clientes') }}" class="nav-btn px-3 py-2 rounded-lg hover:bg-white/20 text-sm font-medium transition"> 👥 Clientes </a>
            <a href="{{ route('cargos') }}" class="nav-btn px-3 py-2 rounded-lg hover:bg-white/20 text-sm font-medium transition"> 🏷️ Cargos </a>
            <a href="{{ route('categorias') }}" class="nav-btn px-3 py-2 rounded-lg hover:bg-white/20 text-sm font-medium transition"> 🗂️ Categorias </a>
            <a href="{{ route('logout') }}" class="px-3 py-2 rounded-lg hover:bg-red-500/20 text-sm font-medium transition text-red-200 hover:text-red-100"> 🚪 Sair </a>
        </div>
    </div>
</nav>