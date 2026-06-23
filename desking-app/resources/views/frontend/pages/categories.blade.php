@extends('layouts.app')
@section('seo_title', 'All Categories | Desking App')
@section('content')
@php $categories = \App\Models\Category::withCount(['posts' => fn($q) => $q->published()])->orderBy('name')->get(); @endphp
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-extrabold text-slate-900 mb-8">All Categories</h1>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($categories as $cat)
        <a href="{{ route('category.show', $cat->slug) }}" class="card p-5 flex items-center gap-4 hover:shadow-md transition-shadow group">
            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="text-indigo-600"><path d="M4 6h16M4 10h16M4 14h8" stroke-width="2" stroke-linecap="round"/></svg>
            </div>
            <div>
                <h2 class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $cat->name }}</h2>
                <p class="text-xs text-slate-400">{{ $cat->posts_count }} posts</p>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endsection
