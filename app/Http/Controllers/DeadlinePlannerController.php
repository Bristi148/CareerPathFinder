<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeadlinePlannerController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $selectedApp = $request->query('application_id');
        $selectedStatus = $request->query('status', 'all');

        $query = Task::whereHas('application', fn($q) => $q->where('user_id', $userId))
            ->with(['application.opportunity']);

        if ($selectedApp) {
            $query->where('application_id', $selectedApp);
        }

        if ($selectedStatus === 'pending') {
            $query->where('completed', false);
        } elseif ($selectedStatus === 'completed') {
            $query->where('completed', true);
        }

        $tasks = $query->orderBy('due_date', 'asc')->get();
        $applications = Application::where('user_id', $userId)->with('opportunity')->get();

        $stats = [
            'total' => $tasks->count(),
            'completed' => $tasks->where('completed', true)->count(),
            'pending' => $tasks->where('completed', false)->count(),
            'due_soon' => $tasks->filter(fn($t) => $t->urgency_status === 'due_soon')->count(),
            'overdue' => $tasks->filter(fn($t) => $t->urgency_status === 'overdue')->count(),
        ];

        return view('deadline-planner.index', compact('tasks', 'applications', 'selectedApp', 'selectedStatus', 'stats'));
    }

    public function toggleTask(Request $request, Task $task)
    {
        abort_if($task->application->user_id !== Auth::id(), 403);

        $task->update([
            'completed' => !$task->completed,
        ]);

        return back()->with('success', 'Milestone task updated.');
    }

    public function storeTask(Request $request)
    {
        $validated = $request->validate([
            'application_id' => ['required', 'exists:applications,id'],
            'description' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date'],
            'buffer_days' => ['nullable', 'integer', 'min:0'],
        ]);

        $app = Application::where('id', $validated['application_id'])->where('user_id', Auth::id())->firstOrFail();

        Task::create([
            'application_id' => $app->id,
            'description' => $validated['description'],
            'due_date' => $validated['due_date'],
            'buffer_days' => $validated['buffer_days'] ?? 0,
            'completed' => false,
        ]);

        return back()->with('success', 'Custom milestone task added.');
    }

    public function destroyTask(Task $task)
    {
        abort_if($task->application->user_id !== Auth::id(), 403);

        $task->delete();

        return back()->with('success', 'Milestone task deleted.');
    }
}
