<x-layout title="Editar tarefa">
    <h2 class="mb-4 text-xl font-bold">Editar tarefa</h2>

    <form method="POST" action="{{ route('tarefas.update', $tarefa) }}" class="rounded border bg-white p-4">
        @csrf
        @method('PUT')
        @include('tarefas._form')
    </form>
</x-layout>
