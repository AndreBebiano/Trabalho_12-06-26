<x-layout title="Nova tarefa">
    <h2 class="mb-4 text-xl font-bold">Criar tarefa</h2>

    <form method="POST" action="{{ route('tarefas.store') }}" class="rounded border bg-white p-4">
        @csrf
        @include('tarefas._form')
    </form>
</x-layout>
