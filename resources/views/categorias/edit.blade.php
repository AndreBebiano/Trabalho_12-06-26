<x-layout title="Editar categoria">
    <h2 class="mb-4 text-xl font-bold">Editar categoria</h2>

    <form method="POST" action="{{ route('categorias.update', $categoria) }}" class="rounded border bg-white p-4">
        @csrf
        @method('PUT')
        @include('categorias._form')
    </form>
</x-layout>
