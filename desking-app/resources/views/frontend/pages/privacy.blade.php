@extends('layouts.app')
@section('seo_title', 'Privacy Policy | Desking App')
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-4xl font-extrabold text-slate-900 mb-4">Privacy Policy</h1>
    <p class="text-slate-500 mb-10">Last updated: January 2, 2026</p>
    <div class="prose-desking">
        <p>Desking App ("we", "our", or "us") is committed to protecting your personal information. This Privacy Policy explains how we collect, use, and safeguard your data when you visit desking.app.</p>
        <h2>Information We Collect</h2>
        <p>We collect information you voluntarily provide (such as your email address for newsletter subscriptions), as well as automatically collected data such as IP address, browser type, and pages visited through standard web analytics tools.</p>
        <h2>How We Use Your Information</h2>
        <p>We use collected information to deliver our newsletter, improve our content, analyze site performance, and comply with legal obligations. We do not sell your personal data to third parties.</p>
        <h2>Cookies</h2>
        <p>We use cookies to improve your experience. Please see our <a href="{{ route('cookie') }}">Cookie Policy</a> for more details.</p>
        <h2>Your Rights</h2>
        <p>You have the right to access, correct, or delete your personal data at any time. To exercise these rights, contact us at privacy@desking.app.</p>
        <h2>Contact</h2>
        <p>For privacy-related inquiries, contact us at <a href="mailto:privacy@desking.app">privacy@desking.app</a>.</p>
    </div>
</div>
@endsection
