@extends('layouts.app')

@section('seo_title', $post->seo_title)
@section('seo_description', $post->seo_description ?? $post->excerpt)
@section('og_title', $post->og_title ?? $post->title)
@section('og_description', $post->og_description ?? $post->excerpt)
@section('og_image', $post->og_image ? asset('storage/'.$post->og_image) : $post->featured_image_url)
@section('og_type', $post->type === 'review' ? 'product' : 'article')
@section('canonical', url('/'.$post->slug))
@if($post->noindex) @section('noindex', true) @endif

@section('schema')
@if($post->type === 'review')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Review",
  "name": "{{ $post->title }}",
  "description": "{{ $post->excerpt }}",
  "reviewRating": {
    "@type": "Rating",
    "ratingValue": "{{ $post->rating }}",
    "bestRating": "5",
    "worstRating": "1"
  },
  "author": {
    "@type": "Person",
    "name": "{{ $post->author?->name ?? 'Desking App Editorial Team' }}"
  },
  "itemReviewed": {
    "@type": "SoftwareApplication",
    "name": "{{ $post->software_name ?? $post->title }}",
    "applicationCategory": "BusinessApplication",
    @if($post->starting_price)
    "offers": {
      "@type": "Offer",
      "price": "{{ $post->starting_price }}",
      "priceCurrency": "USD"
    },
    @endif
    "url": "{{ $post->software_website }}"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Desking App",
    "url": "{{ config('app.url') }}"
  },
  "datePublished": "{{ $post->published_at?->toIso8601String() }}",
  "dateModified": "{{ $post->updated_at->toIso8601String() }}"
}
</script>
@elseif($post->type === 'article')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "{{ $post->title }}",
  "description": "{{ $post->excerpt }}",
  "image": "{{ $post->featured_image_url }}",
  "author": {
    "@type": "Person",
    "name": "{{ $post->author?->name ?? 'Desking App Editorial Team' }}"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Desking App",
    "logo": {"@type": "ImageObject", "url": "{{ asset('images/logo.webp') }}"}
  },
  "datePublished": "{{ $post->published_at?->toIso8601String() }}",
  "dateModified": "{{ $post->updated_at->toIso8601String() }}"
}
</script>
@endif
@endsection

@section('head')
@if($post->seo_tags)
<meta name="keywords" content="{{ implode(', ', $post->seo_tags) }}">
@endif
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="lg:grid lg:grid-cols-[1fr_320px] lg:gap-12">

        {{-- Main Content --}}
        <article>
            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-6">
                <a href="{{ route('home') }}" class="hover:text-indigo-600 transition-colors">Home</a>
                @foreach($post->categories->take(1) as $cat)
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M9 18l6-6-6-6" stroke-width="2"/></svg>
                <a href="{{ route('category.show', $cat->slug) }}" class="hover:text-indigo-600 transition-colors">{{ $cat->name }}</a>
                @endforeach
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M9 18l6-6-6-6" stroke-width="2"/></svg>
                <span class="text-slate-600 truncate max-w-[200px]">{{ $post->title }}</span>
            </nav>

            {{-- Categories --}}
            @if($post->categories->isNotEmpty())
            <div class="flex flex-wrap gap-2 mb-4">
                @foreach($post->categories as $cat)
                <a href="{{ route('category.show', $cat->slug) }}" class="badge-accent text-xs">{{ $cat->name }}</a>
                @endforeach
            </div>
            @endif

            {{-- Title --}}
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-slate-900 leading-tight tracking-tight mb-5">{{ $post->title }}</h1>

            {{-- Meta bar --}}
            <div class="flex flex-wrap items-center gap-4 text-sm text-slate-500 pb-6 border-b border-slate-200 mb-8">
                @if($post->author)
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full overflow-hidden bg-indigo-100">
                        <img src="{{ $post->author->photo_url }}" alt="{{ $post->author->name }}" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <a href="{{ route('author.show', $post->author->slug) }}" class="font-semibold text-slate-700 hover:text-indigo-600 transition-colors">{{ $post->author->name }}</a>
                        @if($post->author->title) <span class="text-slate-400">· {{ $post->author->title }}</span> @endif
                    </div>
                </div>
                @endif
                @if($post->co_author)
                <span class="text-slate-300">·</span>
                <span>Co-author: <a href="{{ route('author.show', $post->coAuthor->slug) }}" class="font-medium text-slate-700 hover:text-indigo-600">{{ $post->coAuthor->name }}</a></span>
                @endif
                @if($post->reviewedBy)
                <span class="text-slate-300">·</span>
                <span>Reviewed by: <a href="{{ route('author.show', $post->reviewedBy->slug) }}" class="font-medium text-slate-700 hover:text-indigo-600">{{ $post->reviewedBy->name }}</a></span>
                @endif
                @if($post->published_at)
                <span class="text-slate-300">·</span>
                <time datetime="{{ $post->published_at->toIso8601String() }}" class="text-slate-500">{{ $post->published_at->format('F j, Y') }}</time>
                @endif
            </div>

            {{-- Featured Image --}}
            @if($post->featured_image)
            <div class="mb-8 rounded-2xl overflow-hidden aspect-[16/7] bg-slate-100">
                <img src="{{ $post->featured_image_url }}" alt="{{ $post->featured_image_alt ?? $post->title }}" class="w-full h-full object-cover">
            </div>
            @endif

            {{-- Review Summary Box --}}
            @if($post->type === 'review' && ($post->summary || $post->rating))
            @include('frontend.components.review-summary', ['post' => $post])
            @endif

            {{-- TOC --}}
            @if($post->content)
            @php
                preg_match_all('/<h2[^>]*>(.*?)<\/h2>/i', $post->content, $matches);
                $toc = $matches[1] ?? [];
            @endphp
            @if(count($toc) >= 3)
            <div class="toc-container mb-8">
                <button id="toc-toggle" class="flex items-center justify-between w-full text-sm font-bold text-slate-800">
                    <span class="flex items-center gap-2">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M4 6h16M4 10h16M4 14h8" stroke-width="2" stroke-linecap="round"/></svg>
                        Table of Contents
                    </span>
                    <svg class="toc-arrow transition-transform" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M6 9l6 6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <div id="toc-content" class="hidden mt-4">
                    <ol class="toc-list space-y-1.5 pl-4 border-l-2 border-indigo-200">
                        @foreach($toc as $i => $heading)
                        @php $cleanHeading = strip_tags($heading); $anchorId = 'section-'.($i+1); @endphp
                        <li><a href="#{{ $anchorId }}" class="toc-list">{{ $cleanHeading }}</a></li>
                        @endforeach
                    </ol>
                </div>
            </div>
            @endif
            @endif

            {{-- Main content --}}
            @if($post->content)
            <div class="prose-desking">
                @php
                    $content = $post->content;
                    $counter = 0;
                    $content = preg_replace_callback('/<h2([^>]*)>/i', function($m) use (&$counter) {
                        $counter++;
                        return '<h2'.$m[1].' id="section-'.$counter.'">';
                    }, $content);
                @endphp
                {!! $content !!}
            </div>
            @endif

            {{-- Gallery --}}
            @if($post->images->isNotEmpty())
            <div class="mt-12">
                <h2 class="text-xl font-bold text-slate-900 mb-5">Screenshots & Gallery</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach($post->images as $img)
                    <div class="aspect-video rounded-xl overflow-hidden bg-slate-100 cursor-pointer hover:opacity-90 transition-opacity">
                        <img
                            data-lightbox="{{ $img->url }}"
                            data-gallery="{{ $post->slug }}"
                            src="{{ $img->url }}"
                            alt="{{ $img->alt ?? $post->title }}"
                            class="w-full h-full object-cover"
                            loading="lazy">
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Pricing Plans --}}
            @if($post->pricingPlans->isNotEmpty())
            <div class="mt-12">
                <h2 class="text-xl font-bold text-slate-900 mb-2">Pricing & Plans</h2>
                <p class="text-sm text-slate-500 mb-6">All prices shown are indicative. Visit the software's website for current pricing.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($post->pricingPlans as $plan)
                    <div class="pricing-card {{ $plan->is_featured ? 'featured' : '' }}">
                        @if($plan->is_featured)
                        <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-indigo-600 text-white text-xs font-bold px-3 py-1 rounded-full">{{ $plan->badge ?? 'Most Popular' }}</div>
                        @elseif($plan->badge)
                        <div class="badge-accent mb-3 self-start">{{ $plan->badge }}</div>
                        @endif
                        <h3 class="font-bold text-slate-900 text-lg mb-1">{{ $plan->name }}</h3>
                        <div class="mb-4">
                            @if($plan->price !== null)
                            <span class="text-3xl font-extrabold text-slate-900">${{ number_format($plan->price, 0) }}</span>
                            <span class="text-sm text-slate-400">/{{ $plan->billing_period ?? 'month' }}</span>
                            @else
                            <span class="text-2xl font-bold text-slate-900">Free</span>
                            @endif
                        </div>
                        @if($plan->features)
                        <ul class="space-y-2.5 flex-1 mb-6">
                            @foreach($plan->features as $feature)
                            <li class="flex items-start gap-2.5 text-sm text-slate-600">
                                <svg width="16" height="16" class="text-emerald-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M5 13l4 4L19 7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                {{ $feature }}
                            </li>
                            @endforeach
                        </ul>
                        @endif
                        @if($plan->effective_affiliate_url)
                        <div class="mt-auto">
                            <a href="{{ $plan->effective_affiliate_url }}" target="_blank" rel="nofollow sponsored" class="{{ $plan->is_featured ? 'btn-primary w-full justify-center' : 'btn-secondary w-full justify-center' }}">
                                Get Pricing
                            </a>
                            <p class="text-center text-xs text-slate-400 mt-1.5">Affiliate Link</p>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Pros & Cons --}}
            @if($post->pros || $post->cons)
            <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 gap-6">
                @if($post->pros)
                <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-6">
                    <h3 class="font-bold text-emerald-900 mb-4 flex items-center gap-2">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="text-emerald-600"><path d="M5 13l4 4L19 7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Pros
                    </h3>
                    <ul class="space-y-2.5">
                        @foreach($post->pros as $pro)
                        <li class="flex items-start gap-2 text-sm text-emerald-800">
                            <svg width="14" height="14" class="flex-shrink-0 mt-0.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M5 13l4 4L19 7" stroke-width="2.5"/></svg>
                            {{ $pro }}
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
                @if($post->cons)
                <div class="bg-red-50 border border-red-100 rounded-2xl p-6">
                    <h3 class="font-bold text-red-900 mb-4 flex items-center gap-2">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="text-red-500"><path d="M6 18L18 6M6 6l12 12" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Cons
                    </h3>
                    <ul class="space-y-2.5">
                        @foreach($post->cons as $con)
                        <li class="flex items-start gap-2 text-sm text-red-800">
                            <svg width="14" height="14" class="flex-shrink-0 mt-0.5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M6 18L18 6M6 6l12 12" stroke-width="2.5"/></svg>
                            {{ $con }}
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
            @endif

            {{-- Verdict --}}
            @if($post->verdict)
            <div class="mt-12 bg-gradient-to-r from-indigo-50 to-violet-50 border border-indigo-100 rounded-2xl p-7">
                <h2 class="font-bold text-slate-900 text-xl mb-4 flex items-center gap-2">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="text-indigo-600"><path d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" stroke-width="2"/></svg>
                    Editor's Verdict
                </h2>
                <div class="prose-desking text-slate-700">{!! nl2br(e($post->verdict)) !!}</div>
                @if($post->affiliate_url)
                <div class="mt-5 flex items-center gap-3">
                    <a href="{{ $post->affiliate_url }}" target="_blank" rel="nofollow sponsored" class="btn-primary">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Visit {{ $post->software_name ?? 'Website' }}
                    </a>
                    <p class="text-xs text-slate-400">Affiliate Link</p>
                </div>
                @endif
            </div>
            @endif

            {{-- Ranking Items --}}
            @if($post->type === 'ranking' && $post->rankingItems->isNotEmpty())
            @include('frontend.components.ranking-list', ['post' => $post])
            @endif

            {{-- Social Share --}}
            <div class="mt-12 pt-8 border-t border-slate-200">
                <p class="text-sm font-semibold text-slate-600 mb-4">Share this article</p>
                <div class="flex items-center gap-3">
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(url('/'.$post->slug)) }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener" class="flex items-center gap-2 bg-slate-900 hover:bg-slate-700 text-white text-sm font-medium px-4 py-2 rounded-xl transition-colors">
                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.744l7.733-8.835L1.254 2.25H8.08l4.253 5.622zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        Share on X
                    </a>
                    <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url('/'.$post->slug)) }}&title={{ urlencode($post->title) }}" target="_blank" rel="noopener" class="flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2 rounded-xl transition-colors">
                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        LinkedIn
                    </a>
                </div>
            </div>

            {{-- User Reviews --}}
            <div class="mt-14">
                <h2 class="text-xl font-bold text-slate-900 mb-6">User Reviews</h2>

                @if(session('review_success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-5 py-4 mb-6 text-sm font-medium">{{ session('review_success') }}</div>
                @endif

                @if($post->userReviews->isNotEmpty())
                <div class="space-y-5 mb-10">
                    @foreach($post->userReviews as $review)
                    <div class="card p-5">
                        <div class="flex items-start justify-between gap-4 mb-3">
                            <div>
                                <p class="font-semibold text-slate-900 text-sm">{{ $review->reviewer_name }}</p>
                                <p class="text-xs text-slate-400">{{ $review->created_at->format('M j, Y') }}</p>
                            </div>
                            <div class="flex items-center gap-0.5 flex-shrink-0">
                                @for($i = 1; $i <= 5; $i++)
                                <svg width="14" height="14" fill="{{ $i <= $review->rating ? '#F59E0B' : '#CBD5E1' }}" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                @endfor
                            </div>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $review->content }}</p>
                    </div>
                    @endforeach
                </div>
                @endif

                {{-- Review Form --}}
                <div class="bg-slate-50 rounded-2xl p-6">
                    <h3 class="font-bold text-slate-900 mb-5">Write a Review</h3>
                    <form action="{{ route('post.review.store', $post->slug) }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="label">Your Name</label>
                                <input type="text" name="reviewer_name" required class="input" placeholder="John Smith">
                            </div>
                            <div>
                                <label class="label">Email (optional)</label>
                                <input type="email" name="reviewer_email" class="input" placeholder="john@example.com">
                            </div>
                        </div>
                        <div>
                            <label class="label">Your Rating</label>
                            <div class="star-input flex items-center gap-2" role="group">
                                <input type="hidden" name="rating" value="0">
                                @for($i = 1; $i <= 5; $i++)
                                <button type="button" data-star="{{ $i }}" class="text-slate-300 hover:text-amber-400 transition-colors cursor-pointer">
                                    <svg width="28" height="28" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                </button>
                                @endfor
                            </div>
                        </div>
                        <div>
                            <label class="label">Your Review</label>
                            <textarea name="content" rows="4" required class="input resize-none" placeholder="Share your experience..."></textarea>
                        </div>
                        <button type="submit" class="btn-primary">Submit Review</button>
                    </form>
                </div>
            </div>
        </article>

        {{-- Sidebar --}}
        <aside class="mt-10 lg:mt-0">
            <div class="sticky top-24 space-y-6">

                {{-- Affiliate CTA --}}
                @if($post->affiliate_url && $post->type === 'review')
                <div class="card p-6 text-center">
                    @if($post->software_logo)
                    <div class="w-16 h-16 rounded-2xl overflow-hidden bg-slate-50 mx-auto mb-4 flex items-center justify-center shadow-sm">
                        <img src="{{ $post->software_logo_url }}" alt="{{ $post->software_name }}" class="w-full h-full object-contain p-2">
                    </div>
                    @endif
                    <h3 class="font-bold text-slate-900 text-base mb-1">{{ $post->software_name ?? $post->title }}</h3>
                    @if($post->rating)
                    <div class="flex items-center justify-center gap-1 mb-3">
                        @for($i = 1; $i <= 5; $i++)
                        <svg width="16" height="16" fill="{{ $i <= round($post->rating) ? '#F59E0B' : '#CBD5E1' }}" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        @endfor
                        <span class="text-sm font-bold text-slate-700 ml-1">{{ number_format($post->rating, 1) }}/5</span>
                    </div>
                    @endif
                    @if($post->starting_price)
                    <p class="text-xs text-slate-500 mb-4">Starting from <strong class="text-slate-800">${{ number_format($post->starting_price, 0) }}/mo</strong></p>
                    @endif
                    <a href="{{ $post->affiliate_url }}" target="_blank" rel="nofollow sponsored" class="btn-primary w-full justify-center mb-1">
                        Get Started
                    </a>
                    <p class="text-xs text-slate-400">Affiliate Link</p>
                    @if($post->software_website)
                    <a href="{{ $post->software_website }}" target="_blank" rel="noopener" class="btn-secondary w-full justify-center mt-2 text-xs">
                        Visit Website
                    </a>
                    @endif
                </div>
                @endif

                {{-- Email capture sidebar --}}
                <div class="card p-6">
                    <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center mb-3">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="text-indigo-600"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-width="2"/></svg>
                    </div>
                    <h3 class="font-bold text-slate-900 text-sm mb-1">Get Weekly Reviews</h3>
                    <p class="text-xs text-slate-500 mb-4">Stay updated with the best software picks.</p>
                    <form action="{{ route('subscribe') }}" method="POST" class="space-y-2">
                        @csrf
                        <input type="email" name="email" placeholder="your@email.com" required class="input text-sm">
                        <button type="submit" class="btn-primary w-full justify-center text-sm">Subscribe Free</button>
                    </form>
                </div>

                {{-- Related --}}
                @if($related->isNotEmpty())
                <div class="card p-5">
                    <h3 class="font-bold text-slate-900 text-sm mb-4">Related Articles</h3>
                    <div class="space-y-4">
                        @foreach($related as $rel)
                        <a href="{{ route('post.show', $rel->slug) }}" class="flex gap-3 group">
                            <div class="w-16 h-12 rounded-xl overflow-hidden bg-slate-100 flex-shrink-0">
                                <img src="{{ $rel->featured_image_url }}" alt="{{ $rel->title }}" class="w-full h-full object-cover">
                            </div>
                            <p class="text-sm font-medium text-slate-700 group-hover:text-indigo-600 transition-colors leading-snug line-clamp-2">{{ $rel->title }}</p>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </aside>
    </div>
</div>
@endsection
