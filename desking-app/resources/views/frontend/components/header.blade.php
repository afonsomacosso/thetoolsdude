@php
    $categories = \App\Models\Category::whereNull('parent_id')->with('children')->orderBy('name')->get();
@endphp
<header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-sm" x-data="{ mobileOpen: false, searchOpen: false }">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-4">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 flex-shrink-0">
                <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                    <rect width="32" height="32" rx="8" fill="#6366F1"/>
                    <path d="M8 10h16M8 16h10M8 22h13" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
                    <circle cx="24" cy="22" r="3" fill="#A5B4FC"/>
                </svg>
                <span class="font-bold text-xl text-slate-900 tracking-tight">Desking<span class="text-indigo-600">.app</span></span>
            </a>

            {{-- Desktop Nav --}}
            <div class="hidden lg:flex items-center gap-1">
                <a href="{{ route('home') }}" class="px-3 py-2 text-sm font-medium text-slate-600 hover:text-indigo-600 transition-colors rounded-lg hover:bg-indigo-50">Home</a>

                {{-- Software Reviews Dropdown --}}
                <div class="relative" x-data="{ open: false }" @mouseenter="open=true" @mouseleave="open=false">
                    <button class="flex items-center gap-1 px-3 py-2 text-sm font-medium text-slate-600 hover:text-indigo-600 transition-colors rounded-lg hover:bg-indigo-50">
                        Reviews
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="transition-transform" :class="open ? 'rotate-180' : ''"><path d="M6 9l6 6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <div x-show="open" x-transition class="absolute top-full left-0 mt-1 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50">
                        <a href="{{ route('category.show', 'software-reviews') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 transition-colors font-medium">All Reviews</a>
                        <div class="h-px bg-slate-100 my-1"></div>
                        <a href="{{ route('category.show', 'software-reviews/antivirus') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">Antivirus</a>
                        <a href="{{ route('category.show', 'software-reviews/ats-software') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">ATS Software</a>
                        <a href="{{ route('category.show', 'software-reviews/hot-desking-tools') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">Hot Desking Tools</a>
                        <a href="{{ route('category.show', 'software-reviews/accounting-software') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">Accounting</a>
                        <a href="{{ route('category.show', 'software-reviews/productivity-apps') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">Productivity</a>
                        <a href="{{ route('category.show', 'software-reviews/ai-platforms') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">AI Platforms</a>
                    </div>
                </div>

                {{-- Topics Dropdown --}}
                <div class="relative" x-data="{ open: false }" @mouseenter="open=true" @mouseleave="open=false">
                    <button class="flex items-center gap-1 px-3 py-2 text-sm font-medium text-slate-600 hover:text-indigo-600 transition-colors rounded-lg hover:bg-indigo-50">
                        Topics
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" :class="open ? 'rotate-180' : ''"><path d="M6 9l6 6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <div x-show="open" x-transition class="absolute top-full left-0 mt-1 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50">
                        <a href="{{ route('category.show', 'hot-desking') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">Hot Desking</a>
                        <a href="{{ route('category.show', 'project-management') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">Project Management</a>
                        <a href="{{ route('category.show', 'hr-software') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">HR Software</a>
                        <a href="{{ route('category.show', 'business-strategy') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">Business Strategy</a>
                        <a href="{{ route('category.show', 'antivirus-cybersecurity') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">Cybersecurity</a>
                        <a href="{{ route('category.show', 'workplace-strategy') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 transition-colors">Workplace Strategy</a>
                    </div>
                </div>

                <a href="{{ route('categories') }}" class="px-3 py-2 text-sm font-medium text-slate-600 hover:text-indigo-600 transition-colors rounded-lg hover:bg-indigo-50">All Topics</a>
                <a href="{{ route('about') }}" class="px-3 py-2 text-sm font-medium text-slate-600 hover:text-indigo-600 transition-colors rounded-lg hover:bg-indigo-50">About</a>
                <a href="{{ route('contact') }}" class="px-3 py-2 text-sm font-medium text-slate-600 hover:text-indigo-600 transition-colors rounded-lg hover:bg-indigo-50">Contact</a>
            </div>

            {{-- Search + CTA --}}
            <div class="flex items-center gap-2">
                {{-- Search toggle --}}
                <button @click="searchOpen = !searchOpen" class="p-2 text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-colors">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="m21 21-4.35-4.35" stroke-width="2" stroke-linecap="round"/></svg>
                </button>

                {{-- Mobile menu --}}
                <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 text-slate-500 hover:text-indigo-600 rounded-xl transition-colors">
                    <svg x-show="!mobileOpen" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M4 6h16M4 12h16M4 18h16" stroke-width="2" stroke-linecap="round"/></svg>
                    <svg x-show="mobileOpen" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M6 18L18 6M6 6l12 12" stroke-width="2" stroke-linecap="round"/></svg>
                </button>
            </div>
        </div>

        {{-- Search Bar --}}
        <div x-show="searchOpen" x-transition class="pb-4">
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="m21 21-4.35-4.35" stroke-width="2" stroke-linecap="round"/></svg>
                <input type="text" data-search-input placeholder="Search reviews, tools, guides..." class="input pl-11 h-12 text-base shadow-sm">
                <div class="absolute top-full left-0 right-0 bg-white rounded-2xl shadow-xl border border-slate-100 overflow-hidden z-50 hidden"></div>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileOpen" x-transition class="lg:hidden pb-4 border-t border-slate-100 pt-4 space-y-1">
            <a href="{{ route('home') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-colors">Home</a>
            <a href="{{ route('category.show', 'software-reviews') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-colors">Software Reviews</a>
            <a href="{{ route('category.show', 'hot-desking') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-colors">Hot Desking</a>
            <a href="{{ route('category.show', 'project-management') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-colors">Project Management</a>
            <a href="{{ route('categories') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-colors">All Topics</a>
            <a href="{{ route('about') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-colors">About</a>
            <a href="{{ route('contact') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-colors">Contact</a>
        </div>
    </nav>
</header>
