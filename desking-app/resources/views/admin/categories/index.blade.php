@extends('layouts.admin')
@section('title', 'Categories')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-slate-100 p-6">
        <h3 class="font-bold text-slate-900 mb-5">Add Category</h3>
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-3">
            @csrf
            <div><label class="label">Name</label><input type="text" name="name" required class="input"></div>
            <div><label class="label">Slug (auto-generated)</label><input type="text" name="slug" class="input font-mono text-sm" placeholder="e.g. project-management"></div>
            <div><label class="label">Parent Category</label>
                <select name="parent_id" class="input text-sm">
                    <option value="">None (top level)</option>
                    @foreach($categories->whereNull('parent_id') as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="label">Description</label><textarea name="description" rows="3" class="input resize-none text-sm"></textarea></div>
            <button type="submit" class="btn-primary">Create Category</button>
        </form>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100"><tr><th class="text-left px-5 py-3 font-semibold text-slate-600">Category</th><th class="text-right px-5 py-3 font-semibold text-slate-600">Actions</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($categories as $cat)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3">
                        <p class="font-medium text-slate-900">{{ $cat->name }}</p>
                        <p class="text-xs text-slate-400">{{ $cat->slug }}@if($cat->parent) · {{ $cat->parent->name }}@endif</p>
                    </td>
                    <td class="px-5 py-3 text-right">
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')
                            <button class="text-red-400 hover:text-red-600 transition-colors"><svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round"/></svg></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
