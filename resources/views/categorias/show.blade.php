<x-layout :title="$categoria->nomeCategoria">
    <div class="rounded border bg-white p-4">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h2 class="text-xl font-bold">{{ $categoria->nomeCategoria }}</h2>
                <p class="text-sm text-gray-600">Tarefas desta categoria: {{ $categoria->tarefas->count() }}</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('categorias.edit', $categoria) }}" class="rounded border px-3 py-2 text-sm">Editar categoria</a>
                <a href="{{ route('tarefas.create') }}" class="rounded border px-3 py-2 text-sm">Nova tarefa</a>
            </div>
        </div>

        <h3 class="mb-2 font-semibold">Títulos das tarefas</h3>

        <div class="space-y-2">
            @forelse ($categoria->tarefas as $tarefa)
                <a href="{{ route('tarefas.show', $tarefa) }}" class="block rounded border bg-gray-50 px-3 py-2 hover:bg-gray-100">
                    {{ $tarefa->tarefa }}
                </a>
            @empty
                <p class="rounded bg-gray-50 p-3 text-gray-600">Esta categoria ainda não tem tarefas.</p>
            @endforelse
        </div>

        <a href="{{ route('categorias.index') }}" class="mt-4 inline-block rounded border px-4 py-2">Voltar</a>
    </div>
</x-layout>
