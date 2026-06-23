@extends('layouts.app')
@section('content')
<div class="max-w-lg mx-auto px-4 py-24 text-center">
    <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
        <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="text-slate-600"><path d="M5 13l4 4L19 7" stroke-width="2.5" stroke-linecap="round"/></svg>
    </div>
    <h1 class="text-2xl font-bold text-slate-900 mb-3">Unsubscribed</h1>
    <p class="text-slate-500 mb-8">You have been successfully unsubscribed from Desking App emails.</p>
    <a href="{{ route('home') }}" class="btn-primary">Back to Home</a>
</div>
@endsection
