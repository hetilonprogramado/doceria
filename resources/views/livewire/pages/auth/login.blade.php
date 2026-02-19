<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;
    public bool $showPassword = false; // Flag para mostrar/esconder senha

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirect(route('dashboard'));
    }

    // Alterna mostrar/esconder senha
    public function togglePassword(): void
    {
        $this->showPassword = !$this->showPassword;
    }
}; 
?>

<!-- Tela de Login -->
<form id="login-form" wire:submit.prevent="login" class="space-y-4">
    <!-- Email -->
    <div>
        <label class="block text-sm font-medium mb-2">Email ou Usuário</label> 
        <input wire:model="form.email" type="email" required id="login-email" placeholder="admin@doceria.com" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-500">
    </div>

    <!-- Senha -->
    <div>
        <label class="block text-sm font-medium mb-2">Senha</label>
        <div class="relative"> 
            <input id="login-password" wire:model="form.password" 
            type="{{ $showPassword ? 'text' : 'password' }}" 
            required placeholder="••••••••" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-500">
            <!-- Botão olho -->
            <!-- <button type="button" wire:click="togglePassword" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 transition-colors">
                <i class="{{ $showPassword ? 'fas fa-eye-slash' : 'fas fa-eye' }}"></i>
            </button> -->
        </div>
    </div>
    <!-- Checkbox Lembre-me -->
    <!-- <div class="flex items-center mb-4">
        <label class="flex items-center">
            <input wire:model="form.remember" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
            <span class="ml-2 text-sm text-[#400d0a] font-['Bree_Serif']">Lembre-me</span>
        </label>
    </div> -->

    <!-- Botão de login -->
    <button type="submit" class="w-full py-3 bg-slate-600 hover:bg-slate-700 text-white rounded-lg font-semibold transition"> Entrar na Doceria </button>

    <!-- Links abaixo do botão, alinhados à esquerda -->
    <div class="flex flex-col items-start space-y-2">
        @if (Route::has('password.request'))
        <a href="{{ route('password.request') }}" wire:navigate class="font-['Bree_Serif'] text-sm text-[#400d0a] hover:text-[#2a0b0b] transition-colors">
            Esqueceu a senha?
        </a>
        @endif
        <a href="{{ route('register') }}" wire:navigate class="font-['Bree_Serif'] text-sm text-[#400d0a] hover:text-[#2a0b0b] transition-colors">
            Fazer cadastro
        </a>
    </div>

    <!-- Mensagem de erro -->
    @error('form.email')
    <div wire:loading.remove wire:target="login" class="toast-message fixed top-4 right-4 px-6 py-4 rounded-lg shadow-lg z-50 flex items-center space-x-3 message-enter bg-red-500 text-white"
        x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
        <i class="fas fa-exclamation-circle text-lg"></i>
        <span class="font-medium">{{ $message }}</span>
    </div>
    @enderror
</form>
