<div class="mt-12">
    <h2 class="text-xl font-bold text-slate-900 mb-2">{{ $post->title }}</h2>
    @if($post->summary)
    <p class="text-slate-500 text-sm mb-8">{{ $post->summary }}</p>
    @endif
    <div class="space-y-4">
        @foreach($post->rankingItems as $item)
        @php $review = $item->reviewPost; @endphp
        <div class="card p-5 flex items-center gap-4 hover:shadow-md transition-shadow">
            {{-- Position --}}
            <div class="w-10 h-10 rounded-xl flex items-center justify-center font-extrabold text-base flex-shrink-0 {{ $item->position <= 3 ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-500' }}">
                {{ $item->position }}
            </div>
            {{-- Logo --}}
            @if($review->software_logo)
            <div class="w-12 h-12 rounded-xl overflow-hidden bg-slate-50 flex-shrink-0 border border-slate-100">
                <img src="{{ $review->software_logo_url }}" alt="{{ $review->software_name }}" class="w-full h-full object-contain p-1.5">
            </div>
            @endif
            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-0.5">
                    <h3 class="font-bold text-slate-900 text-base truncate">{{ $review->software_name ?? $review->title }}</h3>
                    @if($item->badge)
                    <span class="badge-accent text-xs flex-shrink-0">{{ $item->badge }}</span>
                    @endif
                </div>
                <p class="text-sm text-slate-500 line-clamp-1">{{ $item->summary_override ?? $review->excerpt }}</p>
                @if($review->rating)
                <div class="flex items-center gap-1 mt-1.5">
                    @for($i = 1; $i <= 5; $i++)
                    <svg width="12" height="12" fill="{{ $i <= round($review->rating) ? '#F59E0B' : '#CBD5E1' }}" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    @endfor
                    <span class="text-xs font-semibold text-slate-600 ml-1">{{ number_format($review->rating, 1) }}</span>
                </div>
                @endif
            </div>
            {{-- Action buttons --}}
            <div class="flex flex-col gap-2 flex-shrink-0">
                <a href="{{ route('post.show', $review->slug) }}" class="btn-secondary text-xs px-3 py-1.5 whitespace-nowrap">
                    {{ $review->software_name ?? 'Software' }} Review
                </a>
                @if($review->affiliate_url)
                <a href="{{ $review->affiliate_url }}" target="_blank" rel="nofollow sponsored" class="btn-primary text-xs px-3 py-1.5 whitespace-nowrap justify-center">
                    Get Pricing
                </a>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @if($post->verdict)
    <div class="mt-8 bg-gradient-to-r from-indigo-50 to-violet-50 border border-indigo-100 rounded-2xl p-6">
        <h3 class="font-bold text-slate-900 mb-3">Our Verdict</h3>
        <p class="text-slate-700 text-sm leading-relaxed">{!! nl2br(e($post->verdict)) !!}</p>
    </div>
    @endif
</div>
