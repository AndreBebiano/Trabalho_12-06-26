<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Gestor de Tarefas' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f3f4f6; color: #111827; }
        header { background: white; border-bottom: 1px solid #d1d5db; }
        main, header > div { max-width: 1000px; margin: 0 auto; padding-left: 16px; padding-right: 16px; }
        main { padding-top: 24px; padding-bottom: 24px; }
        a { color: inherit; text-decoration: none; }
        input, textarea, select { box-sizing: border-box; font: inherit; }
        button { cursor: pointer; font: inherit; }
        form, .rounded.border.bg-white, article { box-sizing: border-box; }
    </style>
</head>
<body class="min-h-screen bg-gray-100 text-gray-900">
    <header class="border-b bg-white">
        <div class="mx-auto max-w-5xl px-4 py-5">
            <h1 class="text-2xl font-bold">Gestor de Tarefas</h1>
            <nav class="mt-4 flex flex-wrap gap-2 text-sm">
                <a href="{{ route('tarefas.index') }}" class="rounded border px-3 py-2 hover:bg-gray-100">Tarefas</a>
                <a href="{{ route('tarefas.create') }}" class="rounded border px-3 py-2 hover:bg-gray-100">Criar tarefa</a>
                <a href="{{ route('categorias.index') }}" class="rounded border px-3 py-2 hover:bg-gray-100">Categorias</a>
                <a href="{{ route('categorias.create') }}" class="rounded border px-3 py-2 hover:bg-gray-100">Criar categoria</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-6">
        @if (session('sucesso'))
            <div class="mb-4 rounded border border-green-300 bg-green-50 px-4 py-3 text-green-800">
                {{ session('sucesso') }}
            </div>
        @endif

        @if (session('erro'))
            <div class="mb-4 rounded border border-red-300 bg-red-50 px-4 py-3 text-red-800">
                {{ session('erro') }}
            </div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
