@extends('layouts.app')
@section('seo_title', 'Terms & Conditions | Desking App')
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-4xl font-extrabold text-slate-900 mb-4">Terms & Conditions</h1>
    <p class="text-slate-500 mb-10">Last updated: January 2, 2026</p>
    <div class="prose-desking">
        <p>By using desking.app, you agree to the following terms and conditions. Please read them carefully.</p>
        <h2>Use of Content</h2>
        <p>All content on Desking App is protected by copyright. You may not reproduce, distribute, or create derivative works without our express written permission.</p>
        <h2>Affiliate Disclosure</h2>
        <p>Desking App participates in affiliate programs. Purchases made through our links may result in a commission to us at no additional cost to you. See our <a href="{{ route('affiliate') }}">Affiliate Disclosure</a>.</p>
        <h2>Accuracy of Information</h2>
        <p>We strive for accuracy in all our reviews and articles. However, software features and pricing change frequently. Always verify information directly with the software provider before making a purchase.</p>
        <h2>Limitation of Liability</h2>
        <p>Desking App is not liable for any direct, indirect, or consequential damages arising from your use of this website or reliance on its content.</p>
    </div>
</div>
@endsection
