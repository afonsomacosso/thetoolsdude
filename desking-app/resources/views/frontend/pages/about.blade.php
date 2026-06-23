@extends('layouts.app')
@section('seo_title', 'About Us | Desking App – Expert Software Reviews')
@section('seo_description', 'Learn about Desking App, our mission, editorial team and commitment to independent software reviews.')
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-14">
        <h1 class="text-4xl font-extrabold text-slate-900 mb-5">About Desking App</h1>
        <p class="text-xl text-slate-600 max-w-2xl mx-auto leading-relaxed">We help businesses and professionals find the best software solutions through honest, expert-driven reviews and rankings.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-14">
        <div class="card p-6 text-center">
            <div class="w-12 h-12 bg-indigo-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="text-indigo-600"><path d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" stroke-width="2"/></svg>
            </div>
            <h3 class="font-bold text-slate-900 mb-2">100% Independent</h3>
            <p class="text-sm text-slate-500">Our editorial team operates independently from our commercial partnerships. Reviews are based on genuine evaluation.</p>
        </div>
        <div class="card p-6 text-center">
            <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="text-emerald-600"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-width="2"/></svg>
            </div>
            <h3 class="font-bold text-slate-900 mb-2">Expert Reviewers</h3>
            <p class="text-sm text-slate-500">Each review is written by professionals with hands-on experience using the software they evaluate.</p>
        </div>
        <div class="card p-6 text-center">
            <div class="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="text-amber-600"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2"/></svg>
            </div>
            <h3 class="font-bold text-slate-900 mb-2">Regularly Updated</h3>
            <p class="text-sm text-slate-500">We continuously update our reviews to reflect new features, pricing changes, and product updates.</p>
        </div>
    </div>
    <div class="prose-desking max-w-3xl mx-auto">
        <h2>Our Mission</h2>
        <p>Desking App was founded with a clear purpose: to make the process of choosing business software simpler, faster, and more reliable. We know how overwhelming it can be to evaluate dozens of tools, compare pricing tiers, and assess real-world performance.</p>
        <p>Our team of experienced professionals tests and reviews software across every major business category — from project management and HR tools to cybersecurity and CRM platforms. Every review follows our strict <a href="{{ route('editorial') }}">editorial guidelines</a> to ensure accuracy, objectivity, and usefulness.</p>
        <h2>Transparency & Affiliate Partnerships</h2>
        <p>Desking App participates in affiliate marketing programs. When you purchase software through our links, we may receive a commission. This never influences our editorial scores or recommendations — our review methodology is entirely independent. All affiliate relationships are clearly disclosed on every page. You can read more in our <a href="{{ route('affiliate') }}">Affiliate Disclosure</a>.</p>
    </div>
    <div class="mt-14 text-center">
        <h2 class="text-2xl font-bold text-slate-900 mb-3">Meet Our Team</h2>
        <p class="text-slate-500 mb-6">The people behind every review and ranking.</p>
        <a href="{{ route('authors.index') }}" class="btn-primary">View All Authors</a>
    </div>
</div>
@endsection
