<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Todo</title>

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

        .error {
            color: red;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Todo</h1>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('todos.update', $todo) }}" method="POST">
        @csrf
        @method('PATCH')

        <input
            type="text"
            name="title"
            value="{{ old('title', $todo->title) }}"
            placeholder="Enter todo title"
            required
        >

        <textarea
            name="description"
            rows="5"
            placeholder="Enter description"
        >{{ old('description', $todo->description) }}</textarea>

        <input
            type="date"
            name="due_date"
            value="{{ old('due_date', $todo->due_date ? $todo->due_date->format('Y-m-d') : '') }}"
        >

        <button type="submit">
            Update Todo
        </button>

        <a href="{{ route('todos.index') }}">
            Cancel
        </a>
    </form>

</div>

</body>
</html>