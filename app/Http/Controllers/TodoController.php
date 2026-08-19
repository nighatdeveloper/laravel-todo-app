<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index(Request $request)
    {
        $query = auth()->user()->todos();

        if ($request->filter === 'pending') {
            $query->where('completed', false);
        }

        if ($request->filter === 'completed') {
            $query->where('completed', true);
        }

        $todos = $query->latest()->get();

        return view('todos.index', compact('todos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        auth()->user()->todos()->create([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
        ]);

        return redirect()->route('todos.index');
    }

    public function edit(Todo $todo)
    {
        abort_unless($todo->user_id === auth()->id(), 403);

        return view('todos.edit', compact('todo'));
    }

    public function update(Request $request, Todo $todo)
    {
        abort_unless($todo->user_id === auth()->id(), 403);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        $todo->update([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
        ]);

        return redirect()->route('todos.index');
    }

    public function toggle(Todo $todo)
    {
        abort_unless($todo->user_id === auth()->id(), 403);

        $todo->update([
            'completed' => !$todo->completed,
        ]);

        return redirect()->route('todos.index');
    }

    public function destroy(Todo $todo)
    {
        abort_unless($todo->user_id === auth()->id(), 403);

        $todo->delete();

        return redirect()->route('todos.index');
    }
}