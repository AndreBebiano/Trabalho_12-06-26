@php
    $valorEstado = old('estado', $tarefa->estado ?? 'Por Iniciar');
@endphp

<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium">Título da tarefa</label>
        <input type="text" name="tarefa" value="{{ old('tarefa', $tarefa->tarefa ?? '') }}" class="mt-1 w-full rounded border px-3 py-2">
        @error('tarefa')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium">Descrição</label>
        <textarea name="descricao" rows="5" class="mt-1 w-full rounded border px-3 py-2">{{ old('descricao', $tarefa->descricao ?? '') }}</textarea>
        @error('descricao')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-sm font-medium">Categoria</label>
            <select name="categoria_id" class="mt-1 w-full rounded border px-3 py-2">
                <option value="">Escolha uma categoria</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected((string) old('categoria_id', $tarefa->categoria_id ?? '') === (string) $categoria->id)>
                        {{ $categoria->nomeCategoria }}
                    </option>
                @endforeach
            </select>
            @error('categoria_id')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Estado</label>
            <select name="estado" class="mt-1 w-full rounded border px-3 py-2">
                <option value="Por Iniciar" @selected($valorEstado === 'Por Iniciar')>Por Iniciar</option>
                <option value="Em Curso" @selected($valorEstado === 'Em Curso')>Em Curso</option>
                <option value="Concluída" @selected($valorEstado === 'Concluída')>Concluída</option>
            </select>
            @error('estado')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <button class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Guardar</button>
    <a href="{{ route('tarefas.index') }}" class="ml-2 rounded border px-4 py-2">Voltar</a>
</div>
