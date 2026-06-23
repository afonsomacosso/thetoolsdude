<div class="bg-gradient-to-br from-slate-900 to-indigo-950 text-white rounded-2xl p-7 mb-10">
    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
        <div class="flex-1">
            <h2 class="text-lg font-bold text-white mb-2">Quick Summary</h2>
            <p class="text-slate-300 text-sm leading-relaxed">{{ $post->summary }}</p>
            @if($post->affiliate_url)
            <div class="flex items-center gap-3 mt-5">
                <a href="{{ $post->affiliate_url }}" target="_blank" rel="nofollow sponsored" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-5 py-2.5 rounded-xl transition-colors text-sm shadow-lg">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Visit {{ $post->software_name ?? 'Website' }}
                </a>
                <p class="text-xs text-slate-400">Affiliate Link</p>
            </div>
            @endif
        </div>
        @if($post->rating)
        <div class="flex-shrink-0 text-center">
            <div class="w-24 h-24 rounded-2xl bg-indigo-600/30 border border-indigo-500/30 flex flex-col items-center justify-center">
                <span class="text-4xl font-extrabold text-white">{{ number_format($post->rating, 1) }}</span>
                <span class="text-xs text-indigo-300 font-medium">out of 5</span>
            </div>
            <div class="flex items-center justify-center gap-0.5 mt-2">
                @for($i = 1; $i <= 5; $i++)
                <svg width="14" height="14" fill="{{ $i <= round($post->rating) ? '#F59E0B' : '#475569' }}" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                @endfor
            </div>
            <p class="text-xs text-slate-400 mt-1">Editorial Score</p>
        </div>
        @endif
    </div>
</div>
