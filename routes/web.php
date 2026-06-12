<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TaskController::class, 'index'])->name('home');

Route::resource('tarefas', TaskController::class);
Route::post('tarefas/{tarefa}/start', [TaskController::class, 'start'])->name('tarefas.start');
Route::post('tarefas/{tarefa}/finish', [TaskController::class, 'finish'])->name('tarefas.finish');

Route::resource('categorias', CategoryController::class);
