<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categorias = Category::withCount('tarefas')
            ->with(['tarefas' => function ($query) {
                $query->orderByDesc('created_at');
            }])
            ->orderBy('nomeCategoria')
            ->get();

        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create', [
            'categoria' => new Category(),
        ]);
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nomeCategoria' => ['required', 'string', 'max:255'],
        ]);

        Category::create($dados);

        return redirect()->route('categorias.index')->with('sucesso', 'Categoria criada com sucesso.');
    }

    public function show(Category $categoria)
    {
        $categoria->load(['tarefas' => function ($query) {
            $query->orderByDesc('created_at');
        }]);

        return view('categorias.show', compact('categoria'));
    }

    public function edit(Category $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Category $categoria)
    {
        $dados = $request->validate([
            'nomeCategoria' => ['required', 'string', 'max:255'],
        ]);

        $categoria->update($dados);

        return redirect()->route('categorias.index')->with('sucesso', 'Categoria atualizada com sucesso.');
    }

    public function destroy(Category $categoria)
    {
        if ($categoria->tarefas()->exists()) {
            return back()->with('erro', 'Não é possível eliminar uma categoria com tarefas associadas.');
        }

        $categoria->delete();

        return redirect()->route('categorias.index')->with('sucesso', 'Categoria eliminada.');
    }
}
