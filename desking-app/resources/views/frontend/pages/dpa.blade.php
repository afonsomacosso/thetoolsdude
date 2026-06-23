@extends('layouts.app')
@section('seo_title', 'Data Processing Addendum | Desking App')
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-4xl font-extrabold text-slate-900 mb-4">Data Processing Addendum</h1>
    <p class="text-slate-500 mb-10">Effective: January 2, 2026</p>
    <div class="prose-desking">
        <p>This Data Processing Addendum ("DPA") forms part of the agreement between Desking App and users of this website regarding the processing of personal data.</p>
        <h2>Scope</h2>
        <p>This DPA applies to the processing of personal data carried out by Desking App on behalf of its users in connection with newsletter subscriptions and contact form submissions.</p>
        <h2>Data Processing</h2>
        <p>We process your data only for the purposes described in our <a href="{{ route('privacy') }}">Privacy Policy</a> and in compliance with applicable data protection laws including GDPR.</p>
        <h2>Contact</h2>
        <p>For data protection inquiries: dpa@desking.app</p>
    </div>
</div>
@endsection
