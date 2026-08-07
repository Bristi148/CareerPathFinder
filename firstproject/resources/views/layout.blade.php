<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Career Pathfinder</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 min-h-screen">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-10">
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="text-xl font-bold text-indigo-600 tracking-tight">
                Career Pathfinder
            </a>
            <div class="flex items-center gap-6 text-sm font-medium text-slate-600">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Dashboard</a>
                <a href="{{ route('opportunities.index') }}" class="hover:text-indigo-600 transition">Opportunities</a>
                <a href="{{ route('cv-builder.show') }}" class="hover:text-indigo-600 transition">CV Builder</a>

                @php
                    $unreadNotificationsCount = auth()->check() ? \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count() : 0;
                @endphp
                <a href="{{ route('notifications.index') }}" class="hover:text-indigo-600 transition flex items-center gap-1.5">
                    Notifications
                    @if($unreadNotificationsCount > 0)
                        <span class="bg-indigo-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">
                            {{ $unreadNotificationsCount }}
                        </span>
                    @endif
                </a>

                @if(auth()->check() && auth()->user()->isAdmin())
                    <span class="w-px h-5 bg-slate-200"></span>
                    <a href="{{ route('admin.opportunities.index') }}" class="text-indigo-600 hover:underline font-semibold transition">Manage Listings</a>
                    <a href="{{ route('admin.analytics') }}" class="text-indigo-600 hover:underline font-semibold transition">Analytics</a>
                @endif

                <span class="w-px h-5 bg-slate-200"></span>

                <a href="{{ route('profile.edit') }}" class="text-slate-500 hover:text-indigo-600 transition">
                    {{ auth()->user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-500 hover:text-red-600 transition">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-6 py-10">
        @if(session('status'))
            <div class="mb-6 rounded-xl bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm font-medium">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
