@extends('layouts.admin')
@section('title', 'Posts')
@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-2">
        @foreach(['All','review','ranking','article','page'] as $t)
        <a href="{{ $t === 'All' ? route('admin.posts.index') : route('admin.posts.index', ['type'=>$t]) }}" class="px-3 py-1.5 rounded-xl text-sm font-medium transition-colors {{ (request('type') === $t || ($t === 'All' && !request('type'))) ? 'bg-indigo-600 text-white' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">{{ ucfirst($t) }}</a>
        @endforeach
    </div>
    <div class="flex items-center gap-2">
        <form method="GET" action="{{ route('admin.posts.index') }}">
            @if(request('type'))<input type="hidden" name="type" value="{{ request('type') }}">@endif
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="input text-sm w-48">
        </form>
        <div class="relative" x-data="{ open: false }">
            <button @click="open=!open" class="btn-primary text-sm">New Post</button>
            <div x-show="open" @click.outside="open=false" class="absolute right-0 top-full mt-1 w-44 bg-white rounded-xl shadow-xl border border-slate-100 py-1 z-10">
                <a href="{{ route('admin.posts.create', ['type'=>'review']) }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-indigo-50">Review</a>
                <a href="{{ route('admin.posts.create', ['type'=>'ranking']) }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-indigo-50">Ranking</a>
                <a href="{{ route('admin.posts.create', ['type'=>'article']) }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-indigo-50">Article</a>
                <a href="{{ route('admin.posts.create', ['type'=>'page']) }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-indigo-50">Page</a>
            </div>
        </div>
    </div>
</div>
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr>
                <th class="text-left px-5 py-3 font-semibold text-slate-600">Title</th>
                <th class="text-left px-5 py-3 font-semibold text-slate-600 hidden md:table-cell">Type</th>
                <th class="text-left px-5 py-3 font-semibold text-slate-600 hidden lg:table-cell">Author</th>
                <th class="text-left px-5 py-3 font-semibold text-slate-600">Status</th>
                <th class="text-left px-5 py-3 font-semibold text-slate-600 hidden xl:table-cell">Updated</th>
                <th class="text-right px-5 py-3 font-semibold text-slate-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($posts as $post)
            <tr class="hover:bg-slate-50 transition-colors">
                <td class="px-5 py-3.5">
                    <p class="font-semibold text-slate-900 truncate max-w-xs">{{ $post->title }}</p>
                    @if($post->rating)<p class="text-xs text-amber-500 font-medium">{{ $post->rating }}/5</p>@endif
                </td>
                <td class="px-5 py-3.5 hidden md:table-cell">
                    <span class="badge-accent text-xs capitalize">{{ $post->type }}</span>
                </td>
                <td class="px-5 py-3.5 hidden lg:table-cell text-slate-500">{{ $post->author?->name ?? '—' }}</td>
                <td class="px-5 py-3.5">
                    <span class="badge {{ $post->status === 'published' ? 'badge-success' : 'badge-warning' }}">{{ $post->status }}</span>
                </td>
                <td class="px-5 py-3.5 text-slate-400 text-xs hidden xl:table-cell">{{ $post->updated_at->format('M j, Y') }}</td>
                <td class="px-5 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('post.show', $post->slug) }}" target="_blank" class="text-slate-400 hover:text-indigo-600 transition-colors" title="Preview">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" stroke-width="2" stroke-linecap="round"/></svg>
                        </a>
                        <a href="{{ route('admin.posts.edit', $post) }}" class="btn-secondary text-xs px-3 py-1.5">Edit</a>
                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-600 transition-colors">
                                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round"/></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-16 text-slate-400">No posts found.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($posts->hasPages())
    <div class="p-4 border-t border-slate-100">{{ $posts->links() }}</div>
    @endif
</div>
@endsection
