<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #1e293b;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #ddd;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        h1 {
            color: #172554;
            margin: 0;
        }

        .notification {
            padding: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            margin-top: 15px;
            background: #fff;
        }

        .unread {
            background: #eff6ff;
            border-left: 5px solid #2563eb;
        }

        .notification h3 {
            margin-top: 0;
        }

        .message {
            color: #475569;
            line-height: 1.6;
        }

        .date {
            font-size: 13px;
            color: #64748b;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 15px;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 10px 15px;
            border-radius: 7px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .read-btn {
            background: #2563eb;
        }

        .all-btn {
            background: #16a34a;
        }

        .back-btn {
            background: #64748b;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 8px;
            margin: 20px 0;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>My Notifications</h1>

        <a href="{{ route('tasks.index') }}" class="btn back-btn">
            Back to Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($notifications->whereNull('read_at')->count() > 0)
        <form action="{{ route('notifications.readAll') }}" method="POST">
            @csrf
            @method('PATCH')

            <button type="submit" class="btn all-btn">
                Mark All as Read
            </button>
        </form>
    @endif

    @forelse($notifications as $notification)

        <div class="notification {{ $notification->read_at ? '' : 'unread' }}">

            <h3>
                {{ $notification->data['title'] ?? 'Notification' }}
            </h3>

            <p class="message">
                {{ $notification->data['message'] ?? '' }}
            </p>

            <p class="date">
                {{ $notification->created_at->format('d M Y - h:i A') }}
            </p>

            <div class="actions">

                @if(isset($notification->data['task_id']))
                    <a href="{{ route('tasks.show', $notification->data['task_id']) }}"
                       class="btn read-btn">
                        View Task
                    </a>
                @endif

                @if(!$notification->read_at)
                    <form action="{{ route('notifications.read', $notification->id) }}"
                          method="POST">

                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn all-btn">
                            Mark as Read
                        </button>
                    </form>
                @else
                    <span class="date">Read</span>
                @endif

            </div>

        </div>

    @empty

        <div class="empty">
            <h2>No Notifications</h2>
            <p>You don't have any notifications yet.</p>
        </div>

    @endforelse

</div>

</body>
</html>