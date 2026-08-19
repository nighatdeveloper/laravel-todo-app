<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('todos.index');
    }

    return redirect()->route('login');
});

// Dashboard ko Todo App par redirect karo
Route::get('/dashboard', function () {
    return redirect()->route('todos.index');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {

    // Todo App
    Route::get('/todos', [TodoController::class, 'index'])
        ->name('todos.index');

    Route::post('/todos', [TodoController::class, 'store'])
        ->name('todos.store');

    Route::get('/todos/{todo}/edit', [TodoController::class, 'edit'])
        ->name('todos.edit');

    Route::patch('/todos/{todo}', [TodoController::class, 'update'])
        ->name('todos.update');

    Route::patch('/todos/{todo}/toggle', [TodoController::class, 'toggle'])
        ->name('todos.toggle');

    Route::delete('/todos/{todo}', [TodoController::class, 'destroy'])
        ->name('todos.destroy');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';