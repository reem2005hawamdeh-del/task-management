<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    // عرض المهام مع البحث والفلترة
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Task::with(['user', 'assignee']);

        // تحديد المهام حسب دور المستخدم
        if ($user->isAdmin()) {
            // Admin يرى جميع المهام
        } elseif ($user->isManager()) {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('assigned_to', $user->id);
            });
        } else {
            $query->where('assigned_to', $user->id);
        }

        // البحث باسم المهمة
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // التصفية حسب الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // التصفية حسب الموظف
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        $tasks = $query->latest()->get();

        // الإحصائيات
        $totalTasks = $tasks->count();
        $pendingTasks = $tasks->where('status', 'pending')->count();
        $inProgressTasks = $tasks->where('status', 'in_progress')->count();
        $completedTasks = $tasks->where('status', 'completed')->count();

        $employees = User::where('role', 'employee')
            ->orderBy('name')
            ->get();

        return view('tasks.index', compact(
            'tasks',
            'totalTasks',
            'pendingTasks',
            'inProgressTasks',
            'completedTasks',
            'employees'
        ));
    }

    // صفحة إنشاء مهمة
    public function create()
    {
        abort_unless(
            Auth::user()->isAdmin() || Auth::user()->isManager(),
            403
        );

        $employees = User::where('role', 'employee')
            ->orderBy('name')
            ->get();

        return view('tasks.create', compact('employees'));
    }

    // حفظ مهمة جديدة وإرسال إشعار للموظف
    public function store(Request $request)
    {
        $user = Auth::user();

        abort_unless(
            $user->isAdmin() || $user->isManager(),
            403
        );

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
            'due_date' => 'nullable|date',
            'assigned_to' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', 'employee'),
            ],
        ]);

        $validated['user_id'] = $user->id;

        $task = Task::create($validated);

        // إرسال إشعار للموظف المكلّف
        if ($task->assigned_to) {
            $employee = User::find($task->assigned_to);

            if ($employee) {
                $employee->notify(
                    new TaskAssignedNotification($task)
                );
            }
        }

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }

    // عرض تفاصيل المهمة
    public function show(Task $task)
    {
        $this->authorizeViewTask($task);

        $task->load(['user', 'assignee']);

        return view('tasks.show', compact('task'));
    }

    // صفحة تعديل المهمة
    public function edit(Task $task)
    {
        $this->authorizeEditTask($task);

        $employees = User::where('role', 'employee')
            ->orderBy('name')
            ->get();

        return view('tasks.edit', compact('task', 'employees'));
    }

    // تحديث المهمة
    public function update(Request $request, Task $task)
    {
        $user = Auth::user();

        $this->authorizeEditTask($task);

        if ($user->isEmployee()) {
            $validated = $request->validate([
                'status' => 'required|in:pending,in_progress,completed',
            ]);

            $task->update([
                'status' => $validated['status'],
            ]);
        } else {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'status' => 'required|in:pending,in_progress,completed',
                'due_date' => 'nullable|date',
                'assigned_to' => [
                    'nullable',
                    'integer',
                    Rule::exists('users', 'id')->where('role', 'employee'),
                ],
            ]);

            $oldAssignedTo = $task->assigned_to;

            $task->update($validated);

            // إشعار الموظف عند إسناد المهمة إليه لأول مرة
            // أو تغيير الموظف المكلّف بها
            if (
                $task->assigned_to &&
                $task->assigned_to != $oldAssignedTo
            ) {
                $employee = User::find($task->assigned_to);

                if ($employee) {
                    $employee->notify(
                        new TaskAssignedNotification($task)
                    );
                }
            }
        }

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully!');
    }

    // حذف المهمة
    public function destroy(Task $task)
    {
        $user = Auth::user();

        abort_unless(
            $user->isAdmin() ||
            ($user->isManager() && $task->user_id === $user->id),
            403
        );

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task deleted successfully!');
    }

    // التحقق من إمكانية مشاهدة المهمة
    private function authorizeViewTask(Task $task): void
    {
        $user = Auth::user();

        $allowed = $user->isAdmin()
            || $task->user_id === $user->id
            || $task->assigned_to === $user->id;

        abort_unless($allowed, 403);
    }

    // التحقق من إمكانية تعديل المهمة
    private function authorizeEditTask(Task $task): void
    {
        $user = Auth::user();

        $allowed = $user->isAdmin()
            || ($user->isManager() && $task->user_id === $user->id)
            || ($user->isEmployee() && $task->assigned_to === $user->id);

        abort_unless($allowed, 403);
    }
}