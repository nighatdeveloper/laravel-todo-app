<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo App</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h1 {
            text-align: center;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .logout-btn {
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 6px;
        }

        .filters {
            text-align: center;
            margin: 20px 0;
        }

        .filters a {
            display: inline-block;
            margin: 5px;
            background: #eee;
            color: #333;
            border-radius: 6px;
        }

        .filters a.active {
            background: #333;
            color: white;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        button, a {
            padding: 10px 15px;
            cursor: pointer;
            text-decoration: none;
        }

        .todo {
            border: 1px solid #ddd;
            padding: 15px;
            margin-top: 15px;
            border-radius: 8px;
        }

        .completed {
            text-decoration: line-through;
            color: gray;
        }

        .actions {
            margin-top: 10px;
        }

        .due-date {
            color: #555;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top-bar">

        <h1>My Todo App</h1>

        {{-- Logout --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout-btn">
                Logout
            </button>
        </form>

    </div>

    {{-- Filters --}}
    <div class="filters">

        <a
            href="{{ route('todos.index') }}"
            class="{{ !request('filter') ? 'active' : '' }}"
        >
            All
        </a>

        <a
            href="{{ route('todos.index', ['filter' => 'pending']) }}"
            class="{{ request('filter') === 'pending' ? 'active' : '' }}"
        >
            Pending
        </a>

        <a
            href="{{ route('todos.index', ['filter' => 'completed']) }}"
            class="{{ request('filter') === 'completed' ? 'active' : '' }}"
        >
            Completed
        </a>

    </div>

    {{-- Add Todo --}}
    <form action="{{ route('todos.store') }}" method="POST">
        @csrf

        <input
            type="text"
            name="title"
            placeholder="Enter todo title"
            required
        >

        <textarea
            name="description"
            placeholder="Enter description"
        ></textarea>

        <input
            type="date"
            name="due_date"
        >

        <button type="submit">
            Add Todo
        </button>
    </form>

    {{-- Todo List --}}
    @forelse ($todos as $todo)

        <div class="todo">

            <h3 class="{{ $todo->completed ? 'completed' : '' }}">
                {{ $todo->title }}
            </h3>

            @if ($todo->description)
                <p>{{ $todo->description }}</p>
            @endif

            @if ($todo->due_date)
                <p class="due-date">
                    <strong>Due Date:</strong>
                    {{ $todo->due_date->format('d M Y') }}
                </p>
            @endif

            <p>
                <strong>Status:</strong>
                {{ $todo->completed ? 'Completed' : 'Pending' }}
            </p>

            <div class="actions">

                {{-- Complete / Pending --}}
                <form
                    action="{{ route('todos.toggle', $todo) }}"
                    method="POST"
                    style="display:inline;"
                >
                    @csrf
                    @method('PATCH')

                    <button type="submit">
                        {{ $todo->completed ? 'Mark Incomplete' : 'Complete' }}
                    </button>
                </form>

                {{-- Edit --}}
                <a href="{{ route('todos.edit', $todo) }}">
                    Edit
                </a>

                {{-- Delete --}}
                <form
                    action="{{ route('todos.destroy', $todo) }}"
                    method="POST"
                    style="display:inline;"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit">
                        Delete
                    </button>
                </form>

            </div>

        </div>

    @empty

        <p style="text-align:center; margin-top:30px;">
            No todos found.
        </p>

    @endforelse

</div>

</body>
</html>