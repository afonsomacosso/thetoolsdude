@extends('layouts.app')

@section('seo_title', 'Desking App – Expert Software Reviews & Rankings')
@section('seo_description', 'Independent reviews, rankings and comparisons of the best corporate software in the world. Trusted by professionals.')

@section('content')

{{-- Hero --}}
<section class="gradient-hero text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
        <div class="max-w-3xl">
            <div class="badge-accent text-indigo-100 bg-indigo-900/40 mb-6 inline-flex">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="mr-1.5"><path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" stroke-width="2"/></svg>
                Trusted Reviews Since 2023
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight tracking-tight">
                Find the Best<br><span class="text-indigo-300">Corporate Software</span><br>for Your Business
            </h1>
            <p class="mt-6 text-lg text-slate-300 max-w-xl leading-relaxed">
                Expert reviews, unbiased rankings and in-depth comparisons — everything you need to make the right software decision.
            </p>
            <div class="mt-8 max-w-lg">
                <div class="relative">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="m21 21-4.35-4.35" stroke-width="2" stroke-linecap="round"/></svg>
                    <input type="text" data-search-input placeholder="Search for any software..." class="w-full pl-12 pr-4 py-4 bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl text-white placeholder-slate-400 text-base focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:bg-white/15 transition-all">
                    <div class="absolute top-full left-0 right-0 mt-2 bg-white rounded-2xl shadow-2xl border border-slate-100 overflow-hidden z-50 hidden"></div>
                </div>
            </div>
            <div class="flex flex-wrap gap-2 mt-5">
                <a href="{{ route('category.show','software-reviews/antivirus') }}" class="text-xs font-medium text-slate-300 hover:text-white bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-full transition-colors">Antivirus</a>
                <a href="{{ route('category.show','project-management') }}" class="text-xs font-medium text-slate-300 hover:text-white bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-full transition-colors">Project Management</a>
                <a href="{{ route('category.show','hr-software') }}" class="text-xs font-medium text-slate-300 hover:text-white bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-full transition-colors">HR Software</a>
                <a href="{{ route('category.show','hot-desking') }}" class="text-xs font-medium text-slate-300 hover:text-white bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-full transition-colors">Hot Desking</a>
            </div>
        </div>
    </div>
</section>

{{-- Featured Reviews --}}
@if($featured->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Top Rated Software</h2>
            <p class="text-slate-500 text-sm mt-1">Our highest-rated software reviews</p>
        </div>
        <a href="{{ route('category.show','software-reviews') }}" class="btn-ghost">
            View all reviews
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($featured as $post)
        @include('frontend.components.review-card', ['post' => $post])
        @endforeach
    </div>
</section>
@endif

{{-- Email capture mid-page --}}
<section class="bg-gradient-to-r from-indigo-600 to-violet-600 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 text-center">
        <h2 class="text-2xl md:text-3xl font-bold">Get the Weekly Software Digest</h2>
        <p class="mt-3 text-indigo-100 text-base max-w-xl mx-auto">Join thousands of business professionals who trust Desking App for their software decisions.</p>
        <form action="{{ route('subscribe') }}" method="POST" class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto mt-7">
            @csrf
            <input type="email" name="email" placeholder="Enter your email" required class="flex-1 px-5 py-3 rounded-xl bg-white/20 border border-white/30 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white/50 text-sm">
            <button type="submit" class="bg-white text-indigo-700 hover:bg-indigo-50 font-semibold px-6 py-3 rounded-xl text-sm transition-colors flex-shrink-0">Get Access Free</button>
        </form>
        <p class="text-xs text-indigo-200 mt-3">No spam. Unsubscribe anytime.</p>
    </div>
</section>

{{-- Latest Reviews --}}
@if($latestReviews->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold text-slate-900">Latest Reviews</h2>
        <a href="{{ route('category.show','software-reviews') }}" class="btn-ghost">
            See all <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" stroke-linecap="round"/></svg>
        </a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($latestReviews as $post)
        @include('frontend.components.review-card', ['post' => $post])
        @endforeach
    </div>
</section>
@endif

{{-- Rankings --}}
@if($rankings->isNotEmpty())
<section class="bg-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Best Of Rankings</h2>
                <p class="text-slate-500 text-sm mt-1">Curated lists to help you choose faster</p>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($rankings as $post)
            @include('frontend.components.article-card', ['post' => $post])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Latest Articles --}}
@if($latestArticles->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold text-slate-900">From The Blog</h2>
        <a href="{{ route('category.show','guides') }}" class="btn-ghost">
            More from blog <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M5 12h14M12 5l7 7-7 7" stroke-width="2" stroke-linecap="round"/></svg>
        </a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($latestArticles as $post)
        @include('frontend.components.article-card', ['post' => $post])
        @endforeach
    </div>
</section>
@endif

{{-- Categories --}}
<section class="bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-2xl font-bold mb-8">Explore by Category</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($categories as $cat)
            <a href="{{ route('category.show', $cat->slug) }}" class="glass-card rounded-2xl p-4 text-center hover:bg-white/15 transition-colors group">
                <div class="w-10 h-10 bg-indigo-600/30 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-indigo-600/50 transition-colors">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="text-indigo-300"><path d="M4 6h16M4 10h16M4 14h8" stroke-width="2" stroke-linecap="round"/></svg>
                </div>
                <p class="text-sm font-semibold text-slate-200">{{ $cat->name }}</p>
                <p class="text-xs text-slate-500 mt-0.5">{{ $cat->posts_count }} posts</p>
            </a>
            @endforeach
        </div>
    </div>
</section>

@endsection
