@extends('layout-guest')
@section('content')

<h2 class="text-lg font-semibold text-slate-800 mb-1">Welcome back</h2>
<p class="text-sm text-slate-500 mb-6">Log in to see your dashboard.</p>

<form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
    @csrf

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
        <input type="email" name="email" required value="{{ old('email') }}"
               class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
        <input type="password" name="password" required
               class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
    </div>

    <button type="submit"
            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-2.5 rounded-lg transition mt-2">
        Log In
    </button>
</form>

<p class="text-sm text-slate-500 text-center mt-6">
    Don't have an account?
    <a href="{{ route('register') }}" class="text-indigo-600 font-medium hover:underline">Sign up</a>
</p>

@endsection
