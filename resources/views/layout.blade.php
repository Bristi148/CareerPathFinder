<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Career Pathfinder</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen text-slate-800 antialiased flex flex-col">

    <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                
                {{-- Brand Logo --}}
                <div class="flex items-center gap-8">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-indigo-600 font-bold text-lg tracking-tight hover:opacity-90 transition">
                        <span class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center font-extrabold text-sm shadow-xs">CP</span>
                        <span>Career Pathfinder</span>
                    </a>

                    {{-- Primary Navigation --}}
                    @auth
                    <nav class="hidden xl:flex items-center gap-1 text-sm font-medium text-slate-600">
                        <a href="{{ route('dashboard') }}" 
                           class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'hover:bg-slate-100 hover:text-slate-900' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('opportunities.index') }}" 
                           class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('opportunities.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'hover:bg-slate-100 hover:text-slate-900' }}">
                            Opportunities
                        </a>
                        <a href="{{ route('bookmarks.index') }}" 
                           class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('bookmarks.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'hover:bg-slate-100 hover:text-slate-900' }}">
                            Bookmarks
                        </a>
                        <a href="{{ route('applications.tracker') }}" 
                           class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('applications.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'hover:bg-slate-100 hover:text-slate-900' }}">
                            Tracker (Kanban)
                        </a>
                        <a href="{{ route('documents.index') }}" 
                           class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('documents.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'hover:bg-slate-100 hover:text-slate-900' }}">
                            Document Vault
                        </a>
                        <a href="{{ route('progress-assistant.index') }}" 
                           class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('progress-assistant.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'hover:bg-slate-100 hover:text-slate-900' }}">
                            Assistant
                        </a>
                        <a href="{{ route('deadline-planner.index') }}" 
                           class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('deadline-planner.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'hover:bg-slate-100 hover:text-slate-900' }}">
                            Buffer Planner
                        </a>
                        <a href="{{ route('cv-builder.show') }}" 
                           class="px-3 py-1.5 rounded-lg transition {{ request()->routeIs('cv-builder.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'hover:bg-slate-100 hover:text-slate-900' }}">
                            CV Builder
                        </a>
                    </nav>
                    @endauth
                </div>

                {{-- User controls & secondary nav --}}
                @auth
                <div class="flex items-center gap-3">
                    {{-- Quick sub-menu dropdown on small screens --}}
                    <div class="xl:hidden">
                        <select onchange="window.location.href=this.value" class="text-xs bg-slate-100 border border-slate-200 rounded-lg px-2 py-1 font-medium">
                            <option value="{{ route('dashboard') }}" @selected(request()->routeIs('dashboard'))>Dashboard</option>
                            <option value="{{ route('opportunities.index') }}" @selected(request()->routeIs('opportunities.*'))>Opportunities</option>
                            <option value="{{ route('bookmarks.index') }}" @selected(request()->routeIs('bookmarks.*'))>Bookmarks</option>
                            <option value="{{ route('applications.tracker') }}" @selected(request()->routeIs('applications.*'))>Tracker</option>
                            <option value="{{ route('documents.index') }}" @selected(request()->routeIs('documents.*'))>Document Vault</option>
                            <option value="{{ route('progress-assistant.index') }}" @selected(request()->routeIs('progress-assistant.*'))>Assistant</option>
                            <option value="{{ route('deadline-planner.index') }}" @selected(request()->routeIs('deadline-planner.*'))>Buffer Planner</option>
                            <option value="{{ route('cv-builder.show') }}" @selected(request()->routeIs('cv-builder.*'))>CV Builder</option>
                        </select>
                    </div>

                    <a href="{{ route('profile.edit') }}" class="text-sm font-medium text-slate-700 hover:text-indigo-600 flex items-center gap-1.5 bg-slate-50 hover:bg-slate-100 px-3 py-1.5 rounded-lg transition border border-slate-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span class="truncate max-w-[120px]">{{ auth()->user()->name }}</span>
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-700 px-2.5 py-1.5 hover:bg-rose-50 rounded-lg transition">
                            Logout
                        </button>
                    </form>
                </div>
                @endauth

            </div>
        </div>
    </header>

    {{-- Main Page Container --}}
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        {{-- Flash Alerts --}}
        @if(session('success'))
            <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 text-sm font-medium flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 text-lg leading-none">&times;</button>
            </div>
        @endif

        @if(session('status'))
            <div class="mb-6 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-800 px-4 py-3.5 text-sm font-medium flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ session('status') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-indigo-500 hover:text-indigo-800 text-lg leading-none">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 text-sm font-medium shadow-xs">
                <div class="flex items-center gap-2 mb-2 font-semibold text-rose-900">
                    <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Please correct the following errors:</span>
                </div>
                <ul class="list-disc list-inside space-y-1 text-xs ml-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-400 mt-auto">
        <div class="max-w-7xl mx-auto px-4">
            Career Pathfinder &copy; {{ date('Y') }} &middot; Bookmark & Collections &middot; Application Tracker &middot; Document Vault &middot; Progress Assistant &middot; Deadline Buffer Planner
        </div>
    </footer>

</body>
</html>
