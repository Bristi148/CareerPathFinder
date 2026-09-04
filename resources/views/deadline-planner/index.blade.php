@extends('layout')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight flex items-center gap-3">
                <span class="p-2.5 bg-amber-600 text-white rounded-xl shadow-md">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </span>
                Deadline Buffer Planner
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                Back-schedules sub-tasks with built-in buffer time — request LORs 3 weeks early, order transcripts 2 weeks early!
            </p>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="document.getElementById('newTaskModal').classList.remove('hidden')" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl text-sm font-semibold text-white hover:bg-indigo-700 transition shadow-sm">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Add Custom Milestone
            </button>
        </div>
    </div>

    <!-- Stats Bar -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Milestones</div>
            <div class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">✓ Completed</div>
            <div class="mt-1 text-2xl font-bold text-emerald-600">{{ $stats['completed'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-indigo-600 uppercase tracking-wider">⏳ In Progress</div>
            <div class="mt-1 text-2xl font-bold text-indigo-600">{{ $stats['pending'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-amber-600 uppercase tracking-wider">⚠️ Due Soon (<= 3d)</div>
            <div class="mt-1 text-2xl font-bold text-amber-600">{{ $stats['due_soon'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
            <div class="text-xs font-semibold text-rose-600 uppercase tracking-wider">🚨 Overdue</div>
            <div class="mt-1 text-2xl font-bold text-rose-600">{{ $stats['overdue'] }}</div>
        </div>
    </div>

    <!-- Tasks Timeline -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="divide-y divide-slate-100">
            @forelse($tasks as $task)
                <div class="p-5 hover:bg-slate-50/50 transition flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <form method="POST" action="{{ route('deadline-planner.toggleTask', $task) }}" class="mt-1">
                            @csrf
                            @method('PATCH')
                            <input type="checkbox" onchange="this.form.submit()" {{ $task->completed ? 'checked' : '' }}
                                   class="w-5 h-5 text-indigo-600 rounded-md focus:ring-indigo-500 cursor-pointer">
                        </form>
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm {{ $task->completed ? 'line-through text-slate-400' : '' }}">
                                {{ $task->description }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Linked Application: <span class="font-semibold text-slate-700">{{ $task->application->opportunity->title }}</span>
                            </p>
                            @if($task->buffer_days)
                                <p class="text-[11px] text-indigo-600 font-semibold mt-0.5">
                                    🛡️ Buffer: Scheduled {{ $task->buffer_days }} days before official deadline
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="text-right">
                            <div class="text-xs font-bold text-slate-800">
                                {{ $task->due_date?->format('M d, Y') ?? 'No date' }}
                            </div>
                            <span class="inline-block px-2.5 py-0.5 rounded-md text-[10px] font-bold border mt-0.5 {{ $task->badge_class }}">
                                {{ ucfirst(str_replace('_', ' ', $task->urgency_status)) }}
                            </span>
                        </div>

                        <form method="POST" action="{{ route('deadline-planner.destroyTask', $task) }}" onsubmit="return confirm('Delete this milestone?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-slate-400 hover:text-rose-600 p-1.5 rounded-lg hover:bg-rose-50 transition">
                                &times;
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-sm text-slate-500 font-medium">
                    No milestone tasks scheduled yet.
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- New Task Modal -->
<div id="newTaskModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                ⏳ Add Custom Milestone Task
            </h3>
            <button onclick="document.getElementById('newTaskModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
        </div>
        <form method="POST" action="{{ route('deadline-planner.storeTask') }}" class="space-y-4">
            @csrf
            <div>
                <label for="task_app_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Target Application</label>
                <select id="task_app_id" name="application_id" required class="w-full text-sm rounded-xl border-slate-300 bg-slate-50 p-2.5 focus:bg-white focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- Select Application --</option>
                    @foreach($applications as $app)
                        <option value="{{ $app->id }}">{{ $app->opportunity->title }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Milestone Description</label>
                <input type="text" id="description" name="description" required placeholder="e.g. Follow up with Prof. Smith for LOR"
                       class="w-full text-sm rounded-xl border-slate-300 bg-slate-50 p-2.5 focus:bg-white focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label for="due_date" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Target Due Date</label>
                <input type="date" id="due_date" name="due_date" required class="w-full text-sm rounded-xl border-slate-300 bg-slate-50 p-2.5 focus:bg-white focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('newTaskModal').classList.add('hidden')" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700 transition shadow-sm">
                    Schedule Milestone
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
