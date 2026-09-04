@extends('layout')
@section('content')

<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-slate-800">AI CV Builder</h1>
        <span class="text-sm text-slate-400">Question {{ $progress + 1 }} of {{ $total }}</span>
    </div>

    <div class="h-1.5 bg-slate-200 rounded-full overflow-hidden mb-8">
        <div class="h-full bg-indigo-600 transition-all" style="width: {{ ($progress / $total) * 100 }}%"></div>
    </div>

    {{-- Chat history --}}
    <div class="space-y-4 mb-6">
        @foreach($history as $item)
            <div class="flex justify-start">
                <div class="bg-white border border-slate-200 rounded-2xl rounded-bl-sm px-4 py-2.5 text-sm text-slate-700 max-w-md">
                    {{ $item['question'] }}
                </div>
            </div>
            <div class="flex justify-end">
                <div class="bg-indigo-600 text-white rounded-2xl rounded-br-sm px-4 py-2.5 text-sm max-w-md">
                    {{ $item['answer'] }}
                </div>
            </div>
        @endforeach

        {{-- Current question --}}
        <div class="flex justify-start">
            <div class="bg-white border border-slate-200 rounded-2xl rounded-bl-sm px-4 py-2.5 text-sm text-slate-700 max-w-md">
                {{ $question }}
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('cv-builder.answer') }}" class="flex gap-3">
        @csrf
        <input type="text" name="answer" required autofocus placeholder="Type your answer..."
               class="flex-1 rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
        <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 rounded-xl transition">
            Send
        </button>
    </form>

    @if($progress > 0)
        <form method="POST" action="{{ route('cv-builder.restart') }}" class="mt-4">
            @csrf
            <button type="submit" class="text-xs text-slate-400 hover:text-slate-600">Start over</button>
        </form>
    @endif
</div>

@endsection
