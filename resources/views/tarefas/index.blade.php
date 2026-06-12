<x-layout title="Tarefas">
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold">Lista de tarefas</h2>
            <p class="text-sm text-gray-600">As tarefas aparecem das mais recentes para as mais antigas.</p>
        </div>
        <a href="{{ route('tarefas.create') }}" class="rounded bg-blue-600 px-4 py-2 text-center text-white hover:bg-blue-700">Nova tarefa</a>
    </div>

    <div class="mb-5 grid gap-3 sm:grid-cols-4">
        <div class="rounded border bg-white p-3">Total: <strong>{{ $totalTarefas }}</strong></div>
        <div class="rounded border bg-white p-3">Por iniciar: <strong>{{ $totalPorIniciar }}</strong></div>
        <div class="rounded border bg-white p-3">Em curso: <strong>{{ $totalEmCurso }}</strong></div>
        <div class="rounded border bg-white p-3">Concluídas: <strong>{{ $totalConcluidas }}</strong></div>
    </div>

    <form method="GET" class="mb-5 rounded border bg-white p-4">
        <label class="block text-sm font-medium">Procurar no título ou na descrição</label>
        <input type="text" name="pesquisa" value="{{ $pesquisa }}" class="mt-1 w-full rounded border px-3 py-2" placeholder="Texto a procurar">

        <div class="mt-3 flex flex-wrap gap-2">
            <button name="modo" value="todas" class="rounded px-3 py-2 {{ $modo === 'todas' ? 'bg-blue-600 text-white' : 'border bg-white' }}">Mostrar todas</button>
            <button name="modo" value="nao-concluidas" class="rounded px-3 py-2 {{ $modo === 'nao-concluidas' ? 'bg-blue-600 text-white' : 'border bg-white' }}">Não concluídas</button>
            <button name="modo" value="por-iniciar" class="rounded px-3 py-2 {{ $modo === 'por-iniciar' ? 'bg-blue-600 text-white' : 'border bg-white' }}">Por iniciar</button>
            <button name="modo" value="em-curso" class="rounded px-3 py-2 {{ $modo === 'em-curso' ? 'bg-blue-600 text-white' : 'border bg-white' }}">Em curso</button>
        </div>
    </form>

    <div class="space-y-3">
        @forelse ($tarefas as $tarefa)
            <div class="rounded border bg-white p-4">
                <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                    <div>
                        <h3 class="text-lg font-semibold">{{ $tarefa->tarefa }}</h3>
                        <p class="mt-1 text-sm text-gray-600">{{ $tarefa->descricao }}</p>
                        <p class="mt-2 text-sm">
                            <span class="rounded bg-gray-200 px-2 py-1">{{ $tarefa->estado }}</span>
                            <span class="rounded bg-blue-100 px-2 py-1 text-blue-800">{{ $tarefa->categoria?->nomeCategoria }}</span>
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('tarefas.show', $tarefa) }}" class="rounded border px-3 py-2 text-sm">Ver</a>
                        <a href="{{ route('tarefas.edit', $tarefa) }}" class="rounded border px-3 py-2 text-sm">Editar</a>

                        @if ($tarefa->estado === 'Por Iniciar')
                            <form method="POST" action="{{ route('tarefas.start', $tarefa) }}">
                                @csrf
                                <button class="rounded border px-3 py-2 text-sm">Começar</button>
                            </form>
                        @endif

                        @if ($tarefa->estado !== 'Concluída')
                            <form method="POST" action="{{ route('tarefas.finish', $tarefa) }}">
                                @csrf
                                <button class="rounded border px-3 py-2 text-sm">Concluir</button>
                            </form>
                        @endif

                        <form method="POST" action="{{ route('tarefas.destroy', $tarefa) }}" onsubmit="return confirm('Eliminar esta tarefa?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded bg-red-600 px-3 py-2 text-sm text-white">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded border bg-white p-4 text-gray-600">Não existem tarefas para mostrar.</div>
        @endforelse
    </div>
</x-layout>
