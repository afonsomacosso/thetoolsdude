@extends('layouts.app')
@section('seo_title', 'Our Authors | Desking App')
@section('seo_description', 'Meet the expert team behind Desking App reviews and rankings.')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold text-slate-900">Our Authors</h1>
        <p class="text-slate-500 mt-2">Meet the experts behind our software reviews and rankings.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($authors as $author)
        <a href="{{ route('author.show', $author->slug) }}" class="card p-6 flex items-start gap-4 hover:shadow-md transition-shadow group">
            <div class="w-16 h-16 rounded-2xl overflow-hidden bg-indigo-100 flex-shrink-0">
                <img src="{{ $author->photo_url }}" alt="{{ $author->name }}" class="w-full h-full object-cover">
            </div>
            <div>
                <h2 class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $author->name }}</h2>
                @if($author->title)<p class="text-sm text-indigo-600 font-medium">{{ $author->title }}</p>@endif
                @if($author->bio)<p class="text-sm text-slate-500 mt-2 line-clamp-2">{{ $author->bio }}</p>@endif
                <p class="text-xs text-slate-400 mt-2">{{ $author->posts_count }} articles</p>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endsection
