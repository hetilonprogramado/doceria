<!-- PÁGINA FUNCIONÁRIOS -->
<div id="employees" class="page-container active flex-col gap-4 p-4 sm:p-6 max-w-7xl mx-auto w-full fade-in">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-700">Gerenciamento de Funcionários</h2>
        <button wire:click="cadastrar" id="toggle-employee-form" type="button" class="px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white rounded-lg font-semibold transition"> ➕ Novo Funcionário </button>
    </div>
    <!-- Mensagem de Flash -->
    @if (session()->has('message'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('message') }}
        </div>
    @endif
    <div id="employee-form-container" class="bg-white rounded-2xl p-6 shadow-md {{ $formShow ? '' : 'hidden' }}">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold text-lg text-gray-700" id="employee-form-title">{{ $formAcao == 'editar' ? 'Editar' : 'Cadastrar' }} Funcionário</h3>
            <button id="close-employee-form" type="button" class="text-gray-500 hover:text-gray-700 text-2xl">✕</button>
        </div>
        <div class="grid md:grid-cols-3 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Nome *</label> 
                <input id="employee-name" type="text" placeholder="Ex.: Maria Silva" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-500" wire:model="nome">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">CPF *</label> 
                <input id="employee-cpf" type="text" placeholder="000.000.000-00" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-500" wire:model="cpf">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Email *</label> 
                <input id="employee-email" type="email" placeholder="Ex.: maria.silva@example.com" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-500" wire:model="email">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Cargo *</label> 
                <select id="employee-role" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700"   wire:model="cargo_id"> 
                    <option class="text-gray-700" value="">Selecione</option> 
                    @foreach($cargos as $cargo)
                        <option class="text-gray-700" value="{{ $cargo->id }}">{{ $cargo->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Salário (R$) *</label> 
                <input id="employee-salary" type="number" placeholder="0.00" step="0.01" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-500" wire:model="salario">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Telefone</label> 
                <input id="employee-phone" type="tel" placeholder="(11) 9999-9999" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-500" wire:model="phone">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Admissão *</label> 
                <input id="employee-admission" type="date" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-500" wire:model="admissao">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Demissão</label> 
                <input id="employee-dismissal" type="date" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-500" wire:model="demissao">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Status</label> 
                <select id="employee-status" class="w-full px-3 py-2 border rounded-lg focus-ring text-gray-700" wire:model="status"> 
                    <option class="text-gray-700" value="ativo">Ativo</option> 
                    <option class="text-gray-700" value="inativo">Inativo</option> 
                    <option class="text-gray-700" value="licença">Licença</option> 
                </select>
            </div>
        </div>
        <div class="flex gap-3">
            <button id="add-employee-btn" type="button" class="flex-1 bg-slate-600 hover:bg-slate-700 text-white py-2 rounded-lg font-semibold focus-ring transition" wire:click="salvar"> ✓ Salvar Funcionário </button> 
            <button id="cancel-employee-btn" type="button" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 rounded-lg font-semibold focus-ring transition" wire:click="cancelar"> Cancelar </button>
        </div>
        <input type="hidden" id="employee-edit-id" value="">
    </div>
    <h3 class="text-xl font-bold text-gray-700">Funcionários</h3>
    <div id="employees-list" class="grid gap-4">
        <!-- Lista de funcionários -->
        @foreach ($funcionarios as $funcionario)
            <div class="bg-white rounded-xl p-4 shadow-md">
                <div class="flex items-start justify-between">
                    <div>
                        <h4 class="font-bold text-lg text-gray-700">{{ $funcionario->nome }}</h4>
                        <p class="text-sm text-gray-600">{{ $funcionario->cargo->nome }}</p>
                        <p class="text-xs text-gray-500">CPF: {{ $funcionario->cpf }}</p>
                    </div>

                    <div class="text-right">
                        <p class="text-sm text-gray-500">Salário</p>
                        <p class="text-2xl font-bold text-slate-700">R$ {{ number_format($funcionario->salario ?? 0, 2, ',', '.') }}</p>
                        <div class="mt-2">
                            @php $st = strtolower($funcionario->status ?? 'inativo'); @endphp
                            @if($st === 'ativo')
                                <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">Ativo</span>
                            @elseif($st === 'licença' || $st === 'licenca')
                                <span class="inline-block bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-sm font-medium">Licença</span>
                            @else
                                <span class="inline-block bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">Inativo</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-4">
                    <button wire:click="editar({{ $funcionario->id }})" type="button" class="w-full px-4 py-2 bg-blue-100 text-blue-700 rounded-md hover:bg-blue-200 font-semibold">✏️ Editar</button>
                    <button wire:click="confirmarExclusao({{ $funcionario->id }})" type="button" class="w-full px-4 py-2 bg-red-100 text-red-700 rounded-md hover:bg-red-200 font-semibold">✕ Remover</button>
                </div>
            </div>

        @endforeach
    </div>
    @if ($funcionarios->isEmpty())
        <div id="employees-empty" class="bg-white rounded-xl p-8 text-center text-gray-500">
            <p class="text-lg">Nenhum funcionário cadastrado.</p>
        </div>
    @endif
</div>