<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Task Details</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #1e293b;
            padding: 30px 15px;
        }

        .container {
            max-width: 750px;
            margin: 40px auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #ddd;
        }

        h1 {
            color: #172554;
            margin-top: 0;
        }

        h2 {
            margin-top: 25px;
            color: #1e293b;
        }

        .status {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 13px;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .in_progress {
            background: #dbeafe;
            color: #1e40af;
        }

        .completed {
            background: #dcfce7;
            color: #166534;
        }

        .description {
            background: #f8fafc;
            padding: 18px;
            border-radius: 8px;
            line-height: 1.8;
            color: #475569;
            min-height: 60px;
        }

        .info {
            line-height: 2;
            color: #475569;
        }

        .info strong {
            color: #1e293b;
        }

        .divider {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 25px 0;
        }

        .actions {
            margin-top: 30px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .actions a {
            display: inline-block;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 7px;
            color: white;
        }

        .edit {
            background: #2563eb;
        }

        .back {
            background: #64748b;
        }

        @media (max-width: 500px) {
            .container {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Task Details</h1>

    <h2>{{ $task->title }}</h2>

    <p>
        <strong>Status:</strong>

        <span class="status {{ $task->status }}">
            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
        </span>
    </p>

    <hr class="divider">

    <h3>Description</h3>

    <div class="description">
        {{ $task->description ?: 'No description provided.' }}
    </div>

    <hr class="divider">

    <h3>Task Information</h3>

    <p class="info">
        <strong>Created By:</strong>
        {{ $task->user?->name ?? 'Unknown' }}
    </p>

    <p class="info">
        <strong>Assigned To:</strong>
        {{ $task->assignee?->name ?? 'Not Assigned' }}
    </p>

    <p class="info">
        <strong>Due Date:</strong>
        {{ $task->due_date ? $task->due_date->format('d M Y') : 'No due date' }}
    </p>

    <p class="info">
        <strong>Created At:</strong>
        {{ $task->created_at->format('d M Y') }}
    </p>

    <p class="info">
        <strong>Last Updated:</strong>
        {{ $task->updated_at->format('d M Y') }}
    </p>

    <div class="actions">

        @if(
            Auth::user()->isAdmin() ||
            (Auth::user()->isManager() && $task->user_id === Auth::id()) ||
            (Auth::user()->isEmployee() && $task->assigned_to === Auth::id())
        )
            <a href="{{ route('tasks.edit', $task->id) }}" class="edit">
                Edit Task
            </a>
        @endif

        <a href="{{ route('tasks.index') }}" class="back">
            Back to Dashboard
        </a>

    </div>

</div>

</body>
</html>