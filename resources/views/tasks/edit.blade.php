<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #ddd;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin: 10px 0 20px;
            border: 1px solid #ccc;
            border-radius: 7px;
            box-sizing: border-box;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 7px;
            cursor: pointer;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Task</h1>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Task Title</label>
        <input
            type="text"
            name="title"
            value="{{ old('title', $task->title) }}"
            required
        >

        <label>Description</label>
        <textarea name="description" rows="4">{{ old('description', $task->description) }}</textarea>

        <label>Status</label>
        <select name="status" required>
            <option value="pending" {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>
                Pending
            </option>

            <option value="in_progress" {{ old('status', $task->status) == 'in_progress' ? 'selected' : '' }}>
                In Progress
            </option>

            <option value="completed" {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>
                Completed
            </option>
        </select>

        <label>Assign To Employee</label>
        <select name="assigned_to">
            <option value="">-- Not Assigned --</option>

            @foreach($employees as $employee)
                <option
                    value="{{ $employee->id }}"
                    {{ old('assigned_to', $task->assigned_to) == $employee->id ? 'selected' : '' }}
                >
                    {{ $employee->name }} ({{ $employee->email }})
                </option>
            @endforeach
        </select>

        <label>Due Date</label>
        <input
            type="date"
            name="due_date"
            value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
        >

        <button type="submit">Update Task</button>

    </form>

    <br><br>

    <a href="{{ route('tasks.index') }}">Back to Tasks</a>

</div>

</body>
</html>