@extends('layout')
@section('content')

<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Notification Center</h1>
            <p class="text-slate-500 text-sm mt-0.5">Manage your in-app alerts and updates.</p>
        </div>
        <div class="flex gap-3">
            @if($notifications->where('is_read', false)->count() > 0)
                <form method="POST" action="{{ route('notifications.markAllAsRead') }}">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 bg-indigo-50 hover:bg-indigo-100/80 px-3.5 py-2 rounded-xl transition">
                        Mark all as read
                    </button>
                </form>
            @endif
            @if($notifications->count() > 0)
                <form method="POST" action="{{ route('notifications.clearAll') }}">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100/80 px-3.5 py-2 rounded-xl transition">
                        Clear all
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="space-y-3">
        @forelse($notifications as $notif)
            <div class="bg-white border rounded-2xl p-5 shadow-sm transition duration-150 flex items-start justify-between gap-4
                {{ $notif->is_read ? 'border-slate-200 opacity-70' : 'border-indigo-100 bg-indigo-50/10' }}">
                <div class="space-y-1">
                    <p class="text-sm font-medium text-slate-700 leading-relaxed">{{ $notif->message }}</p>
                    <span class="text-xs text-slate-400 block">{{ $notif->sent_at ? $notif->sent_at->diffForHumans() : $notif->created_at->diffForHumans() }}</span>
                </div>
                
                @if(!$notif->is_read)
                    <form method="POST" action="{{ route('notifications.markAsRead', $notif->id) }}" class="flex-shrink-0">
                        @csrf
                        <button type="submit" class="text-xs text-indigo-600 hover:underline font-semibold" title="Mark as read">
                            Mark Read
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center shadow-sm">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <h3 class="text-base font-semibold text-slate-800 mb-1">All caught up!</h3>
                <p class="text-sm text-slate-500">You don't have any notifications at the moment.</p>
            </div>
        @endforelse
    </div>
</div>

@endsection
