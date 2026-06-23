@extends('layouts.admin')
@section('title', 'Authors')
@section('content')
<div class="flex justify-end mb-6"><a href="{{ route('admin.authors.create') }}" class="btn-primary">Add Author</a></div>
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-100">
            <tr><th class="text-left px-5 py-3 font-semibold text-slate-600">Author</th><th class="text-left px-5 py-3 font-semibold text-slate-600 hidden md:table-cell">Title</th><th class="text-right px-5 py-3 font-semibold text-slate-600">Actions</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($authors as $author)
            <tr class="hover:bg-slate-50">
                <td class="px-5 py-4"><div class="flex items-center gap-3">
                    <img src="{{ $author->photo_url }}" class="w-9 h-9 rounded-xl object-cover bg-slate-100">
                    <div><p class="font-semibold text-slate-900">{{ $author->name }}</p><p class="text-xs text-slate-400">{{ $author->slug }}</p></div>
                </div></td>
                <td class="px-5 py-4 hidden md:table-cell text-slate-500">{{ $author->title ?? '—' }}</td>
                <td class="px-5 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.authors.edit', $author) }}" class="btn-secondary text-xs px-3 py-1.5">Edit</a>
                        <form action="{{ route('admin.authors.destroy', $author) }}" method="POST" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-400 hover:text-red-600"><svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round"/></svg></button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
