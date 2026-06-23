@php
    $footerCategories = \App\Models\Category::where('show_in_footer', true)->orderBy('name')->get();
@endphp
<footer class="bg-slate-900 text-slate-300">

    {{-- Newsletter strip --}}
    <div class="border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <h3 class="text-white font-bold text-lg">Stay ahead of the curve</h3>
                <p class="text-slate-400 text-sm mt-1">Get the best software reviews and rankings delivered weekly.</p>
            </div>
            <form action="{{ route('subscribe') }}" method="POST" class="flex gap-2 w-full md:w-auto">
                @csrf
                <input type="email" name="email" placeholder="your@email.com" required class="input bg-slate-800 border-slate-700 text-white placeholder-slate-500 focus:ring-indigo-500 w-full md:w-64">
                <button type="submit" class="btn-primary flex-shrink-0">Subscribe Free</button>
            </form>
        </div>
    </div>

    {{-- Main footer --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">

            {{-- Brand --}}
            <div class="lg:col-span-1">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 mb-4">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                        <rect width="32" height="32" rx="8" fill="#6366F1"/>
                        <path d="M8 10h16M8 16h10M8 22h13" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
                        <circle cx="24" cy="22" r="3" fill="#A5B4FC"/>
                    </svg>
                    <span class="font-bold text-xl text-white">Desking<span class="text-indigo-400">.app</span></span>
                </a>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Independent reviews and rankings of the world's best corporate software. We help businesses make smarter technology decisions.
                </p>
                <div class="flex items-center gap-3 mt-5">
                    <a href="#" class="w-9 h-9 bg-slate-800 hover:bg-indigo-600 rounded-xl flex items-center justify-center transition-colors">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.744l7.733-8.835L1.254 2.25H8.08l4.253 5.622zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 bg-slate-800 hover:bg-indigo-600 rounded-xl flex items-center justify-center transition-colors">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                </div>
            </div>

            {{-- Company --}}
            <div>
                <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-5">Company</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">About Us</a></li>
                    <li><a href="{{ route('authors.index') }}" class="hover:text-white transition-colors">Our Authors</a></li>
                    <li><a href="{{ route('editorial') }}" class="hover:text-white transition-colors">Editorial Guidelines</a></li>
                    <li><a href="{{ route('affiliate') }}" class="hover:text-white transition-colors">Affiliate Disclosure</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact</a></li>
                </ul>
            </div>

            {{-- Legal --}}
            <div>
                <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-5">Legal & Support</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('privacy') }}" class="hover:text-white transition-colors">Privacy Policy</a></li>
                    <li><a href="{{ route('terms') }}" class="hover:text-white transition-colors">Terms & Conditions</a></li>
                    <li><a href="{{ route('cookie') }}" class="hover:text-white transition-colors">Cookie Policy</a></li>
                    <li><a href="{{ route('donottrack') }}" class="hover:text-white transition-colors">Do Not Track</a></li>
                    <li><a href="{{ route('dpa') }}" class="hover:text-white transition-colors">Data Processing Addendum</a></li>
                    <li><a href="/sitemap.xml" class="hover:text-white transition-colors">Sitemap</a></li>
                </ul>
            </div>

            {{-- Topics A-Z --}}
            <div>
                <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-5">All Topics</h4>
                <ul class="space-y-2 text-sm columns-1">
                    @foreach($footerCategories as $cat)
                    <li><a href="{{ route('category.show', $cat->slug) }}" class="hover:text-white transition-colors">{{ $cat->name }}</a></li>
                    @endforeach
                    @if($footerCategories->isEmpty())
                    <li><a href="{{ route('category.show', 'hot-desking') }}" class="hover:text-white transition-colors">Hot Desking</a></li>
                    <li><a href="{{ route('category.show', 'project-management') }}" class="hover:text-white transition-colors">Project Management</a></li>
                    <li><a href="{{ route('category.show', 'hr-software') }}" class="hover:text-white transition-colors">HR Software</a></li>
                    <li><a href="{{ route('category.show', 'antivirus-cybersecurity') }}" class="hover:text-white transition-colors">Cybersecurity</a></li>
                    <li><a href="{{ route('category.show', 'software-reviews') }}" class="hover:text-white transition-colors">Software Reviews</a></li>
                    @endif
                </ul>
            </div>
        </div>

        {{-- Disclaimer --}}
        <div class="mt-14 pt-8 border-t border-slate-800">
            <p class="text-xs text-slate-500 leading-relaxed max-w-4xl">
                <strong class="text-slate-400">Disclaimer:</strong> Desking App participates in affiliate marketing programs. When you click on links to products we recommend and make a purchase, we may earn a commission at no additional cost to you. Our editorial team maintains full independence and reviews are based on genuine evaluation. All affiliate links are clearly marked. &copy; {{ date('Y') }} Desking App. All rights reserved.
            </p>
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mt-4">
                <p class="text-xs text-slate-600">Made with dedication for better software decisions worldwide.</p>
                <div class="flex items-center gap-4 text-xs text-slate-600">
                    <a href="/sitemap.xml" class="hover:text-slate-400 transition-colors">XML Sitemap</a>
                    <a href="/robots.txt" class="hover:text-slate-400 transition-colors">Robots.txt</a>
                </div>
            </div>
        </div>
    </div>
</footer>

@if(session('subscribe_success'))
<div x-data="{ show: true }" x-show="show" x-transition class="fixed bottom-6 right-6 bg-emerald-600 text-white px-5 py-3 rounded-2xl shadow-xl text-sm font-medium flex items-center gap-2 z-50">
    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M5 13l4 4L19 7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    {{ session('subscribe_success') }}
    <button @click="show=false" class="ml-2 opacity-70 hover:opacity-100">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M6 18L18 6M6 6l12 12" stroke-width="2.5"/></svg>
    </button>
</div>
@endif
