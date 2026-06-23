@extends('layouts.admin')
@section('title', 'Newsletter')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-slate-100 p-6">
        <h3 class="font-bold text-slate-900 mb-5">Send Newsletter</h3>
        <form action="{{ route('admin.newsletters.send') }}" method="POST" class="space-y-4">
            @csrf
            <div><label class="label">Subject</label><input type="text" name="subject" required class="input"></div>
            <div>
                <label class="label">Select Posts to Feature</label>
                <div class="space-y-2 max-h-64 overflow-y-auto border border-slate-200 rounded-xl p-3">
                    @foreach($posts as $post)
                    <label class="flex items-start gap-2.5 cursor-pointer">
                        <input type="checkbox" name="post_ids[]" value="{{ $post->id }}" class="w-4 h-4 mt-0.5 rounded text-indigo-600">
                        <div><p class="text-sm font-medium text-slate-800">{{ $post->title }}</p><p class="text-xs text-slate-400">{{ $post->type }} · {{ $post->published_at?->format('M j') }}</p></div>
                    </label>
                    @endforeach
                </div>
            </div>
            <button type="submit" class="btn-primary" onclick="return confirm('Send to all active subscribers?')">Send Newsletter</button>
        </form>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="p-5 border-b border-slate-100"><h3 class="font-bold text-slate-900">Sent Newsletters</h3></div>
        <div class="divide-y divide-slate-100">
            @forelse($newsletters as $nl)
            <div class="p-4">
                <p class="font-semibold text-slate-900 text-sm">{{ $nl->subject }}</p>
                <p class="text-xs text-slate-400 mt-1">Sent to {{ $nl->sent_count }} · {{ $nl->sent_at?->format('M j, Y') }}</p>
            </div>
            @empty
            <div class="p-8 text-center text-slate-400 text-sm">No newsletters sent yet.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
