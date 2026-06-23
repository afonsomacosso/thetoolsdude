@if($paginator->hasPages())
<nav class="flex items-center justify-center gap-2">
    @if($paginator->onFirstPage())
    <span class="w-9 h-9 flex items-center justify-center rounded-xl border border-slate-200 text-slate-300 cursor-not-allowed">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M15 18l-6-6 6-6" stroke-width="2" stroke-linecap="round"/></svg>
    </span>
    @else
    <a href="{{ $paginator->previousPageUrl() }}" class="w-9 h-9 flex items-center justify-center rounded-xl border border-slate-200 hover:bg-indigo-50 hover:border-indigo-200 text-slate-600 transition-colors">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M15 18l-6-6 6-6" stroke-width="2" stroke-linecap="round"/></svg>
    </a>
    @endif
    @foreach($elements as $element)
        @if(is_string($element))
        <span class="text-slate-400 text-sm">···</span>
        @endif
        @if(is_array($element))
            @foreach($element as $page => $url)
            @if($page == $paginator->currentPage())
            <span class="w-9 h-9 flex items-center justify-center rounded-xl bg-indigo-600 text-white text-sm font-semibold">{{ $page }}</span>
            @else
            <a href="{{ $url }}" class="w-9 h-9 flex items-center justify-center rounded-xl border border-slate-200 hover:bg-indigo-50 text-slate-600 text-sm transition-colors">{{ $page }}</a>
            @endif
            @endforeach
        @endif
    @endforeach
    @if($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" class="w-9 h-9 flex items-center justify-center rounded-xl border border-slate-200 hover:bg-indigo-50 hover:border-indigo-200 text-slate-600 transition-colors">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M9 18l6-6-6-6" stroke-width="2" stroke-linecap="round"/></svg>
    </a>
    @else
    <span class="w-9 h-9 flex items-center justify-center rounded-xl border border-slate-200 text-slate-300 cursor-not-allowed">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M9 18l6-6-6-6" stroke-width="2" stroke-linecap="round"/></svg>
    </span>
    @endif
</nav>
@endif
