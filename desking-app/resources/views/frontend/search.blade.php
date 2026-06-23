@extends('layouts.app')
@section('seo_title', 'Search: '.$query.' | Desking App')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-2xl font-bold text-slate-900 mb-2">Search Results</h1>
    @if($query)<p class="text-slate-500 mb-8">Showing results for "<strong class="text-slate-700">{{ $query }}</strong>"</p>@endif
    <form action="{{ route('search') }}" method="GET" class="mb-10">
        <div class="relative max-w-xl">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="m21 21-4.35-4.35" stroke-width="2" stroke-linecap="round"/></svg>
            <input type="text" name="q" value="{{ $query }}" class="input pl-11 h-12" placeholder="Search software, reviews, guides...">
        </div>
    </form>
    @if($posts->isEmpty())
    <div class="text-center py-20 text-slate-400">
        <p class="font-medium">No results found. Try different keywords.</p>
    </div>
    @else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        @foreach($posts as $post)
        @include('frontend.components.article-card', ['post' => $post])
        @endforeach
    </div>
    {{ $posts->links('frontend.components.pagination') }}
    @endif
</div>
@endsection
