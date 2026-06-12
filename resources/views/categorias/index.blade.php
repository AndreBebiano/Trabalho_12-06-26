<x-layout title="Categorias">
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold">Categorias</h2>
            <p class="text-sm text-gray-600">Aqui aparece a estatística de tarefas por categoria.</p>
        </div>
        <a href="{{ route('categorias.create') }}" class="rounded bg-blue-600 px-4 py-2 text-center text-white hover:bg-blue-700">Nova categoria</a>
    </div>

    <div class="space-y-3">
        @forelse ($categorias as $categoria)
            <div class="rounded border bg-white p-4">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h3 class="text-lg font-semibold">{{ $categoria->nomeCategoria }}</h3>
                        <p class="text-sm text-gray-600">Número de tarefas: <strong>{{ $categoria->tarefas_count }}</strong></p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('categorias.show', $categoria) }}" class="rounded border px-3 py-2 text-sm">Ver tarefas</a>
                        <a href="{{ route('categorias.edit', $categoria) }}" class="rounded border px-3 py-2 text-sm">Editar</a>
                        <form method="POST" action="{{ route('categorias.destroy', $categoria) }}" onsubmit="return confirm('Eliminar esta categoria?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded bg-red-600 px-3 py-2 text-sm text-white">Eliminar</button>
                        </form>
                    </div>
                </div>

                <div class="mt-3 rounded bg-gray-50 p-3">
                    <p class="mb-2 text-sm font-medium">Títulos das tarefas:</p>
                    @forelse ($categoria->tarefas as $tarefa)
                        <a href="{{ route('tarefas.show', $tarefa) }}" class="mr-2 mt-2 inline-block rounded border bg-white px-2 py-1 text-sm">
                            {{ $tarefa->tarefa }}
                        </a>
                    @empty
                        <p class="text-sm text-gray-600">Esta categoria ainda não tem tarefas.</p>
                    @endforelse
                </div>
            </div>
        @empty
            <div class="rounded border bg-white p-4 text-gray-600">Ainda não existem categorias.</div>
        @endforelse
    </div>
</x-layout>
