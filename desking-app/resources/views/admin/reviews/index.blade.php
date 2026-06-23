@extends('layouts.admin')
@section('title', 'User Reviews')
@section('content')
<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-100"><tr><th class="text-left px-5 py-3 font-semibold text-slate-600">Review</th><th class="text-left px-5 py-3 font-semibold text-slate-600 hidden md:table-cell">Post</th><th class="text-left px-5 py-3 font-semibold text-slate-600">Status</th><th class="text-right px-5 py-3 font-semibold text-slate-600">Actions</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($reviews as $review)
            <tr class="hover:bg-slate-50">
                <td class="px-5 py-4">
                    <p class="font-semibold text-slate-900">{{ $review->reviewer_name }} — {{ $review->rating }}/5</p>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $review->content }}</p>
                </td>
                <td class="px-5 py-4 hidden md:table-cell"><a href="{{ route('post.show', $review->post->slug) }}" class="text-indigo-600 hover:underline text-xs">{{ Str::limit($review->post->title, 40) }}</a></td>
                <td class="px-5 py-4"><span class="badge {{ $review->approved ? 'badge-success' : 'badge-warning' }}">{{ $review->approved ? 'Approved' : 'Pending' }}</span></td>
                <td class="px-5 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        @if(!$review->approved)
                        <form action="{{ route('admin.reviews.approve', $review) }}" method="POST">@csrf @method('PATCH')<button class="btn-secondary text-xs px-3 py-1.5">Approve</button></form>
                        @endif
                        <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-400 hover:text-red-600"><svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round"/></svg></button></form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center py-16 text-slate-400">No user reviews yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4 border-t border-slate-100">{{ $reviews->links() }}</div>
</div>
@endsection
