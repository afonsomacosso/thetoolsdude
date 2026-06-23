@extends('layouts.app')
@section('seo_title', 'Do Not Track | Desking App')
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-4xl font-extrabold text-slate-900 mb-4">Do Not Track</h1>
    <div class="prose-desking">
        <p>Desking App respects your privacy preferences. When your browser sends a Do Not Track (DNT) signal, we honor it by limiting our data collection to essential analytics only.</p>
        <p>You can enable DNT in your browser settings. For more information on how we handle your data, see our <a href="{{ route('privacy') }}">Privacy Policy</a>.</p>
    </div>
</div>
@endsection
