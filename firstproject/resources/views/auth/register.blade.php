@extends('layout-guest')
@section('content')

<h2 class="text-lg font-semibold text-slate-800 mb-1">Create your account</h2>
<p class="text-sm text-slate-500 mb-6">Tell us a bit about yourself to get started.</p>

<form method="POST" action="{{ route('register.store') }}" class="space-y-4">
    @csrf

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Full Name</label>
        <input type="text" name="name" required value="{{ old('name') }}"
               class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
    </div>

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

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Confirm Password</label>
        <input type="password" name="password_confirmation" required
               class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
    </div>

    <div class="pt-2 border-t border-slate-100">
        <label class="block text-sm font-medium text-slate-700 mb-1 mt-3">Your Future Plan</label>
        <p class="text-xs text-slate-400 mb-2">What are you working toward? You can refine this later.</p>
        <input type="text" name="career_goal" value="{{ old('career_goal') }}"
               placeholder="e.g. Become a Machine Learning Engineer"
               class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
    </div>

    <button type="submit"
            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-2.5 rounded-lg transition mt-2">
        Create Account
    </button>
</form>

<p class="text-sm text-slate-500 text-center mt-6">
    Already have an account?
    <a href="{{ route('login') }}" class="text-indigo-600 font-medium hover:underline">Log in</a>
</p>

@endsection
