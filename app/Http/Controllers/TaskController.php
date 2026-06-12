<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    private array $estados = ['Por Iniciar', 'Em Curso', 'Concluída'];

    public function index(Request $request)
    {
        $modo = $request->get('modo', 'todas');
        $pesquisa = $request->get('pesquisa');

        $tarefas = Task::with('categoria')->orderByDesc('created_at');

        if ($pesquisa) {
            $tarefas->where(function ($query) use ($pesquisa) {
                $query->where('tarefa', 'like', '%' . $pesquisa . '%')
                    ->orWhere('descricao', 'like', '%' . $pesquisa . '%');
            });
        }

        if ($modo === 'nao-concluidas') {
            $tarefas->where('estado', '!=', 'Concluída');
        } elseif ($modo === 'por-iniciar') {
            $tarefas->where('estado', 'Por Iniciar');
        } elseif ($modo === 'em-curso') {
            $tarefas->where('estado', 'Em Curso');
        }

        return view('tarefas.index', [
            'tarefas' => $tarefas->get(),
            'modo' => $modo,
            'pesquisa' => $pesquisa,
            'totalTarefas' => Task::count(),
            'totalConcluidas' => Task::where('estado', 'Concluída')->count(),
            'totalPorIniciar' => Task::where('estado', 'Por Iniciar')->count(),
            'totalEmCurso' => Task::where('estado', 'Em Curso')->count(),
        ]);
    }

    public function create()
    {
        return view('tarefas.create', [
            'tarefa' => new Task(),
            'categorias' => Category::orderBy('nomeCategoria')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'tarefa' => ['required', 'string', 'max:255'],
            'descricao' => ['required', 'string'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'estado' => ['required', 'in:' . implode(',', $this->estados)],
        ]);

        Task::create($dados);

        return redirect()->route('tarefas.index')->with('sucesso', 'Tarefa criada com sucesso.');
    }

    public function show(Task $tarefa)
    {
        $tarefa->load('categoria');

        return view('tarefas.show', compact('tarefa'));
    }

    public function edit(Task $tarefa)
    {
        return view('tarefas.edit', [
            'tarefa' => $tarefa,
            'categorias' => Category::orderBy('nomeCategoria')->get(),
        ]);
    }

    public function update(Request $request, Task $tarefa)
    {
        $dados = $request->validate([
            'tarefa' => ['required', 'string', 'max:255'],
            'descricao' => ['required', 'string'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'estado' => ['required', 'in:' . implode(',', $this->estados)],
        ]);

        $tarefa->update($dados);

        return redirect()->route('tarefas.show', $tarefa)->with('sucesso', 'Tarefa atualizada com sucesso.');
    }

    public function destroy(Task $tarefa)
    {
        $tarefa->delete();

        return redirect()->route('tarefas.index')->with('sucesso', 'Tarefa eliminada.');
    }

    public function start(Task $tarefa)
    {
        $tarefa->update(['estado' => 'Em Curso']);

        return back()->with('sucesso', 'A tarefa começou a ser resolvida.');
    }

    public function finish(Task $tarefa)
    {
        $tarefa->update(['estado' => 'Concluída']);

        return back()->with('sucesso', 'A tarefa foi concluída.');
    }
}
