<x-layout :title="$tarefa->tarefa">
    <div class="rounded border bg-white p-4">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h2 class="text-xl font-bold">{{ $tarefa->tarefa }}</h2>
                <p class="mt-2 text-sm">
                    <span class="rounded bg-gray-200 px-2 py-1">{{ $tarefa->estado }}</span>
                    <span class="rounded bg-blue-100 px-2 py-1 text-blue-800">{{ $tarefa->categoria?->nomeCategoria }}</span>
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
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
            </div>
        </div>

        <p class="font-semibold">Descrição</p>
        <p class="mt-1 whitespace-pre-line text-gray-700">{{ $tarefa->descricao }}</p>

        <div class="mt-5 rounded bg-gray-50 p-3 text-sm">
            <p>ID: {{ $tarefa->id }}</p>
            <p>Criada em: {{ $tarefa->created_at->format('d/m/Y H:i') }}</p>
            <p>Atualizada em: {{ $tarefa->updated_at->format('d/m/Y H:i') }}</p>
        </div>

        <a href="{{ route('tarefas.index') }}" class="mt-4 inline-block rounded border px-4 py-2">Voltar</a>
    </div>
</x-layout>
