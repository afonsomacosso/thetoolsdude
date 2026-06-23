@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5 mb-8">
    @foreach([
        ['label'=>'Total Posts','value'=>$stats['posts'],'icon'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z','color'=>'indigo'],
        ['label'=>'Published','value'=>$stats['published'],'icon'=>'M5 13l4 4L19 7','color'=>'emerald'],
        ['label'=>'Drafts','value'=>$stats['drafts'],'icon'=>'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5','color'=>'amber'],
        ['label'=>'Subscribers','value'=>$stats['subscribers'],'icon'=>'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z','color'=>'violet'],
        ['label'=>'Reviews','value'=>$stats['reviews'],'icon'=>'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z','color'=>'amber'],
        ['label'=>'Pending Reviews','value'=>$stats['pending_reviews'],'icon'=>'M12 8v4m0 4h.01','color'=>'red'],
        ['label'=>'Categories','value'=>$stats['categories'],'icon'=>'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z','color'=>'slate'],
    ] as $stat)
    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-9 h-9 bg-{{ $stat['color'] }}-100 rounded-xl flex items-center justify-center">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="text-{{ $stat['color'] }}-600"><path d="{{ $stat['icon'] }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ $stat['label'] }}</p>
        </div>
        <p class="text-3xl font-extrabold text-slate-900">{{ $stat['value'] }}</p>
    </div>
    @endforeach
</div>
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm">
    <div class="flex items-center justify-between p-6 border-b border-slate-100">
        <h2 class="font-bold text-slate-900">Recent Posts</h2>
        <a href="{{ route('admin.posts.index') }}" class="btn-ghost text-sm">View all</a>
    </div>
    <div class="divide-y divide-slate-100">
        @foreach($recent_posts as $post)
        <div class="flex items-center gap-4 p-4 hover:bg-slate-50 transition-colors">
            <span class="badge {{ $post->status === 'published' ? 'badge-success' : 'badge-warning' }}">{{ $post->status }}</span>
            <span class="badge-accent text-xs">{{ $post->type }}</span>
            <p class="flex-1 text-sm font-medium text-slate-800 truncate">{{ $post->title }}</p>
            <p class="text-xs text-slate-400 flex-shrink-0">{{ $post->updated_at->diffForHumans() }}</p>
            <a href="{{ route('admin.posts.edit', $post) }}" class="btn-secondary text-xs px-3 py-1.5 flex-shrink-0">Edit</a>
        </div>
        @endforeach
    </div>
</div>
@endsection
