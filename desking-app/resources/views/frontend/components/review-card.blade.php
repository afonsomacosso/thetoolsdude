<article class="card-review flex flex-col h-full overflow-hidden group">
    <a href="{{ route('post.show', $post->slug) }}" class="relative aspect-[16/9] overflow-hidden bg-slate-100 flex-shrink-0">
        <img
            src="{{ $post->featured_image_url }}"
            alt="{{ $post->featured_image_alt ?? $post->title }}"
            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
            loading="lazy">
        @if($post->rating)
        <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm px-2.5 py-1 rounded-xl flex items-center gap-1.5 shadow-sm">
            <svg width="14" height="14" fill="#F59E0B" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            <span class="text-xs font-bold text-slate-900">{{ number_format($post->rating, 1) }}</span>
        </div>
        @endif
        @if($post->software_logo)
        <div class="absolute top-3 right-3 w-10 h-10 bg-white rounded-xl shadow-sm overflow-hidden">
            <img src="{{ $post->software_logo_url }}" alt="{{ $post->software_name }}" class="w-full h-full object-contain p-1">
        </div>
        @endif
    </a>
    <div class="p-5 flex flex-col flex-1">
        @if($post->categories->isNotEmpty())
        <div class="flex flex-wrap gap-1.5 mb-3">
            @foreach($post->categories->take(2) as $cat)
            <a href="{{ route('category.show', $cat->slug) }}" class="badge-accent text-xs hover:bg-indigo-100 transition-colors">{{ $cat->name }}</a>
            @endforeach
        </div>
        @endif
        <h3 class="font-bold text-slate-900 text-base leading-snug mb-2 group-hover:text-indigo-600 transition-colors line-clamp-2">
            <a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
        </h3>
        @if($post->excerpt)
        <p class="text-sm text-slate-500 leading-relaxed line-clamp-2 flex-1">{{ $post->excerpt }}</p>
        @endif
        <div class="flex items-center justify-between mt-4 pt-4 border-t border-slate-100">
            <div class="flex items-center gap-2">
                @if($post->author)
                <div class="w-7 h-7 rounded-full overflow-hidden bg-indigo-100 flex-shrink-0">
                    <img src="{{ $post->author->photo_url }}" alt="{{ $post->author->name }}" class="w-full h-full object-cover">
                </div>
                <span class="text-xs font-medium text-slate-500">{{ $post->author->name }}</span>
                @endif
            </div>
            @if($post->rating)
            <div class="flex items-center gap-0.5">
                @for($i = 1; $i <= 5; $i++)
                <svg width="12" height="12" fill="{{ $i <= round($post->rating) ? '#F59E0B' : '#CBD5E1' }}" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                @endfor
            </div>
            @endif
        </div>
    </div>
</article>
