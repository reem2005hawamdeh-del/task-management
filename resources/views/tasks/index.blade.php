<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Management Dashboard</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        .navbar {
            background: #1e293b;
            color: white;
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .navbar h2 {
            font-size: 23px;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .notification-btn {
            background: #f59e0b;
            color: white;
            padding: 10px 16px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
        }

        .logout-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 7px;
            cursor: pointer;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 30px auto;
        }

        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .welcome h1 {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .role {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            text-transform: capitalize;
        }

        .add-btn {
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 7px;
            font-weight: bold;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .stat-card h3 {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .stat-card p {
            font-size: 28px;
            font-weight: bold;
        }

        .filters {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .filters h3 {
            margin-bottom: 15px;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .filter-form input,
        .filter-form select {
            flex: 1;
            min-width: 150px;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        .search-btn,
        .reset-btn {
            padding: 11px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            color: white;
            font-weight: bold;
        }

        .search-btn {
            background: #2563eb;
        }

        .reset-btn {
            background: #64748b;
        }

        .section-title {
            margin-bottom: 18px;
        }

        .tasks-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
        }

        .task-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .task-card h3 {
            margin-bottom: 12px;
            color: #1e293b;
        }

        .task-description {
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .task-info {
            margin-bottom: 9px;
            font-size: 14px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-in_progress {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .status-completed {
            background: #dcfce7;
            color: #166534;
        }

        .task-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .task-actions a,
        .task-actions button {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            cursor: pointer;
            font-size: 13px;
        }

        .view-btn {
            background: #0f766e;
        }

        .edit-btn {
            background: #2563eb;
        }

        .delete-btn {
            background: #dc2626;
        }

        .empty {
            background: white;
            padding: 35px;
            text-align: center;
            border-radius: 10px;
            color: #64748b;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 15px;
            }

            .container {
                width: 94%;
            }

            .welcome h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <h2>Task Manager</h2>

    <div class="nav-actions">
        <a href="{{ route('notifications.index') }}" class="notification-btn">
            Notifications
            ({{ Auth::user()->unreadNotifications()->count() }})
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</nav>

<div class="container">

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="welcome">
        <div>
            <h1>Welcome Back, {{ Auth::user()->name }}!</h1>
            <span class="role">{{ Auth::user()->role }}</span>
        </div>

        @if(in_array(Auth::user()->role, ['admin', 'manager']))
            <a href="{{ route('tasks.create') }}" class="add-btn">
                + Add New Task
            </a>
        @endif
    </div>

    <div class="stats">
        <div class="stat-card">
            <h3>Total Tasks</h3>
            <p>{{ $stats['total'] ?? 0 }}</p>
        </div>

        <div class="stat-card">
            <h3>Pending Tasks</h3>
            <p>{{ $stats['pending'] ?? 0 }}</p>
        </div>

        <div class="stat-card">
            <h3>In Progress</h3>
            <p>{{ $stats['in_progress'] ?? 0 }}</p>
        </div>

        <div class="stat-card">
            <h3>Completed</h3>
            <p>{{ $stats['completed'] ?? 0 }}</p>
        </div>
    </div>

    <div class="filters">
        <h3>Search & Filter Tasks</h3>

        <form action="{{ route('tasks.index') }}" method="GET" class="filter-form">

            <input
                type="text"
                name="search"
                placeholder="Search by task title..."
                value="{{ request('search') }}"
            >

            <select name="status">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                    Pending
                </option>
                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>
                    In Progress
                </option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                    Completed
                </option>
            </select>

            @if(Auth::user()->role !== 'employee')
                <select name="assigned_to">
                    <option value="">All Employees</option>

                    @foreach($employees as $employee)
                        <option
                            value="{{ $employee->id }}"
                            {{ request('assigned_to') == $employee->id ? 'selected' : '' }}
                        >
                            {{ $employee->name }}
                        </option>
                    @endforeach
                </select>
            @endif

            <button type="submit" class="search-btn">Search</button>

            <a href="{{ route('tasks.index') }}" class="reset-btn">Reset</a>

        </form>
    </div>

    <h2 class="section-title">Tasks</h2>

    @if($tasks->count() > 0)

        <div class="tasks-grid">

            @foreach($tasks as $task)

                <div class="task-card">

                    <h3>{{ $task->title }}</h3>

                    <p class="task-description">
                        {{ Str::limit($task->description, 120) }}
                    </p>

                    <div class="task-info">
                        <strong>Status:</strong>

                        <span class="status status-{{ $task->status }}">
                            {{ str_replace('_', ' ', $task->status) }}
                        </span>
                    </div>

                    <div class="task-info">
                        <strong>Created By:</strong>
                        {{ $task->creator->name ?? 'N/A' }}
                    </div>

                    <div class="task-info">
                        <strong>Assigned To:</strong>
                        {{ $task->assignee->name ?? 'Not Assigned' }}
                    </div>

                    <div class="task-info">
                        <strong>Due Date:</strong>
                        {{ $task->due_date ?? 'No Due Date' }}
                    </div>

                    <div class="task-actions">

                        <a href="{{ route('tasks.show', $task->id) }}"
                           class="view-btn">
                            View
                        </a>

                        @if(
                            Auth::user()->role === 'admin' ||
                            (Auth::user()->role === 'manager' && $task->created_by == Auth::id()) ||
                            (Auth::user()->role === 'employee' && $task->assigned_to == Auth::id())
                        )
                            <a href="{{ route('tasks.edit', $task->id) }}"
                               class="edit-btn">
                                Edit
                            </a>
                        @endif

                        @if(
                            Auth::user()->role === 'admin' ||
                            (Auth::user()->role === 'manager' && $task->created_by == Auth::id())
                        )
                            <form action="{{ route('tasks.destroy', $task->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this task?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-btn">
                                    Delete
                                </button>
                            </form>
                        @endif

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="empty">
            <h3>No Tasks Found</h3>
            <p>There are no tasks matching your search.</p>
        </div>

    @endif

</div>

</body>
</html>