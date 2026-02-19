<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bree+Serif&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">    
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full m-0 p-0 bg-slate-50">
        <div id="app" class="h-full flex flex-col">
            <div id="auth-screen" class="fixed inset-0 bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center p-4 z-50">
                <div class="bg-white rounded-3xl p-8 max-w-md w-full shadow-2xl">
                    <div class="text-center mb-8">
                        <div class="text-6xl mb-4">
                            🧁
                        </div>
                        <h1 class="text-3xl font-bold text-slate-800 mb-2">Doceria Encanto</h1>
                        <p class="text-gray-600">Sistema de Gerenciamento</p>
                    </div>
                
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>