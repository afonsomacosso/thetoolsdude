@extends('layouts.app')
@section('seo_title', 'Contact Us | Desking App')
@section('seo_description', 'Get in touch with the Desking App editorial team for inquiries, partnerships, or corrections.')
@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-extrabold text-slate-900 mb-4">Contact Us</h1>
        <p class="text-slate-600">Have a question, partnership inquiry, or noticed something that needs a correction? We'd love to hear from you.</p>
    </div>
    <div class="card p-8">
        @if(session('contact_success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-5 py-4 mb-6 text-sm font-medium">Thank you! We'll get back to you within 48 hours.</div>
        @endif
        <form class="space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div><label class="label">Full Name</label><input type="text" class="input" placeholder="Your name" required></div>
                <div><label class="label">Email</label><input type="email" class="input" placeholder="your@email.com" required></div>
            </div>
            <div><label class="label">Subject</label><input type="text" class="input" placeholder="What's this about?"></div>
            <div><label class="label">Message</label><textarea rows="6" class="input resize-none" placeholder="Write your message..." required></textarea></div>
            <button type="submit" class="btn-primary">Send Message</button>
        </form>
    </div>
    <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 gap-6 text-center">
        <div class="card p-6">
            <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="text-indigo-600"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-width="2"/></svg>
            </div>
            <h3 class="font-bold text-slate-900 text-sm mb-1">Editorial Team</h3>
            <p class="text-xs text-slate-500">editorial@desking.app</p>
        </div>
        <div class="card p-6">
            <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="text-indigo-600"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2"/></svg>
            </div>
            <h3 class="font-bold text-slate-900 text-sm mb-1">Partnerships</h3>
            <p class="text-xs text-slate-500">partnerships@desking.app</p>
        </div>
    </div>
</div>
@endsection
