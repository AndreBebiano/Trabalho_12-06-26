<x-layout title="Nova categoria">
    <h2 class="mb-4 text-xl font-bold">Criar categoria</h2>

    <form method="POST" action="{{ route('categorias.store') }}" class="rounded border bg-white p-4">
        @csrf
        @include('categorias._form')
    </form>
</x-layout>
