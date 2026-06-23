@extends('layouts.app')
@section('seo_title', $author->name.' | Author at Desking App')
@section('seo_description', $author->bio ? Str::limit($author->bio, 155) : $author->name.' writes expert software reviews and guides at Desking App.')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="card p-8 mb-10 flex flex-col sm:flex-row items-start gap-7">
        <div class="w-24 h-24 rounded-2xl overflow-hidden bg-indigo-100 flex-shrink-0 shadow-md">
            <img src="{{ $author->photo_url }}" alt="{{ $author->name }}" class="w-full h-full object-cover">
        </div>
        <div class="flex-1">
            <h1 class="text-3xl font-extrabold text-slate-900">{{ $author->name }}</h1>
            @if($author->title)<p class="text-indigo-600 font-semibold mt-1">{{ $author->title }}</p>@endif
            @if($author->bio)<p class="text-slate-600 mt-3 leading-relaxed max-w-2xl">{{ $author->bio }}</p>@endif
            <div class="flex items-center gap-3 mt-5">
                @if($author->twitter)<a href="https://twitter.com/{{ $author->twitter }}" target="_blank" rel="noopener" class="btn-secondary text-xs">X / Twitter</a>@endif
                @if($author->linkedin)<a href="{{ $author->linkedin }}" target="_blank" rel="noopener" class="btn-secondary text-xs">LinkedIn</a>@endif
            </div>
        </div>
    </div>
    <h2 class="text-xl font-bold text-slate-900 mb-6">Articles by {{ $author->name }}</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        @foreach($posts as $post)
        @include('frontend.components.article-card', ['post' => $post])
        @endforeach
    </div>
    {{ $posts->links('frontend.components.pagination') }}
</div>
@endsection
