<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Doceria - Sistema de Gerenciamento</title>

        <script src="https://cdn.tailwindcss.com"></script>
        <script src="/_sdk/element_sdk.js"></script>
        <script src="/_sdk/data_sdk.js"></script>   
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Font Awesome -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

        <!-- CSS do Projeto -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">

        @livewireStyles
    </head>
    <body class="h-full m-0 p-0 bg-slate-50">
        <!-- Sistema Principal -->
        <div id="app">
            <!-- Sidebar -->        
            @livewire('layout.sidebar')
            <!-- Conteúdo Principal -->
            <div class="h-full flex flex-col">
                <!-- Dashboard -->
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
