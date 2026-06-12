<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium">Nome da categoria</label>
        <input type="text" name="nomeCategoria" value="{{ old('nomeCategoria', $categoria->nomeCategoria ?? '') }}" class="mt-1 w-full rounded border px-3 py-2">
        @error('nomeCategoria')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <button class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Guardar</button>
    <a href="{{ route('categorias.index') }}" class="ml-2 rounded border px-4 py-2">Voltar</a>
</div>
