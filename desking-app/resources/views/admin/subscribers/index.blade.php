@extends('layouts.admin')
@section('title', 'Subscribers')
@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-slate-500 text-sm">{{ $subscribers->total() }} total subscribers</p>
    <a href="{{ route('admin.subscribers.export') }}" class="btn-secondary text-sm">Export CSV</a>
</div>
<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-100"><tr><th class="text-left px-5 py-3 font-semibold text-slate-600">Email</th><th class="text-left px-5 py-3 font-semibold text-slate-600 hidden md:table-cell">Name</th><th class="text-left px-5 py-3 font-semibold text-slate-600">Status</th><th class="text-left px-5 py-3 font-semibold text-slate-600 hidden lg:table-cell">Subscribed</th></tr></thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($subscribers as $sub)
            <tr class="hover:bg-slate-50">
                <td class="px-5 py-3 font-medium text-slate-800">{{ $sub->email }}</td>
                <td class="px-5 py-3 text-slate-500 hidden md:table-cell">{{ $sub->name ?? '—' }}</td>
                <td class="px-5 py-3"><span class="badge {{ $sub->active ? 'badge-success' : 'bg-red-50 text-red-700 badge' }}">{{ $sub->active ? 'Active' : 'Unsubscribed' }}</span></td>
                <td class="px-5 py-3 text-slate-400 text-xs hidden lg:table-cell">{{ $sub->created_at->format('M j, Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4 border-t border-slate-100">{{ $subscribers->links() }}</div>
</div>
@endsection
