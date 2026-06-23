<article class="card flex flex-col h-full overflow-hidden group">
    <a href="{{ route('post.show', $post->slug) }}" class="relative aspect-[16/9] overflow-hidden bg-slate-100 flex-shrink-0">
        <img
            src="{{ $post->featured_image_url }}"
            alt="{{ $post->featured_image_alt ?? $post->title }}"
            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
            loading="lazy">
    </a>
    <div class="p-5 flex flex-col flex-1">
        @if($post->categories->isNotEmpty())
        <div class="flex flex-wrap gap-1.5 mb-3">
            @foreach($post->categories->take(1) as $cat)
            <a href="{{ route('category.show', $cat->slug) }}" class="text-xs font-semibold text-indigo-600 uppercase tracking-wider hover:text-indigo-800 transition-colors">{{ $cat->name }}</a>
            @endforeach
        </div>
        @endif
        <h3 class="font-bold text-slate-900 text-base leading-snug mb-2 group-hover:text-indigo-600 transition-colors line-clamp-2 flex-1">
            <a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
        </h3>
        @if($post->excerpt)
        <p class="text-sm text-slate-500 line-clamp-2 mb-4">{{ $post->excerpt }}</p>
        @endif
        <div class="flex items-center gap-2 mt-auto">
            @if($post->author)
            <div class="w-7 h-7 rounded-full overflow-hidden bg-indigo-100 flex-shrink-0">
                <img src="{{ $post->author->photo_url }}" alt="{{ $post->author->name }}" class="w-full h-full object-cover">
            </div>
            <span class="text-xs font-medium text-slate-500">{{ $post->author->name }}</span>
            <span class="text-xs text-slate-300">·</span>
            @endif
            <span class="text-xs text-slate-400">{{ $post->published_at?->format('M j, Y') }}</span>
        </div>
    </div>
</article>
