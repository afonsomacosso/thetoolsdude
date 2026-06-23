@extends('layouts.app')
@section('seo_title', ($category->meta_title ?? $category->name).' | Desking App')
@section('seo_description', $category->meta_description ?? 'Browse all '.$category->name.' articles and reviews on Desking App.')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold text-slate-900">{{ $category->name }}</h1>
        @if($category->description)
        <p class="text-slate-500 mt-2 max-w-2xl">{{ $category->description }}</p>
        @endif
    </div>
    @if($posts->isEmpty())
    <div class="text-center py-24 text-slate-400">
        <svg class="mx-auto mb-4" width="48" height="48" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-width="2"/></svg>
        <p class="font-medium">No posts in this category yet.</p>
    </div>
    @else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
        @foreach($posts as $post)
            @if($post->type === 'review')
            @include('frontend.components.review-card', ['post' => $post])
            @else
            @include('frontend.components.article-card', ['post' => $post])
            @endif
        @endforeach
    </div>
    {{ $posts->links('frontend.components.pagination') }}
    @endif
</div>
@endsection
