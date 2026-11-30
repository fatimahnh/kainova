@props(['eyebrow' => '', 'title', 'desc' => '', 'tone' => 'orange'])
@php
    $emerald = $tone === 'emerald';
    $bg      = $emerald ? 'from-emerald-50' : 'from-orange-50';
    $pill    = $emerald ? 'border-emerald-200 text-emerald-700' : 'border-orange-200 text-orange-600';
    $blob    = $emerald ? 'bg-emerald-200/50' : 'bg-orange-200/50';
    $c1      = $emerald ? '#6EE7B7' : '#FDBA74';
    $c2      = $emerald ? '#059669' : '#EA580C';
@endphp
<section class="relative overflow-hidden bg-gradient-to-b {{ $bg }} to-white border-b border-stone-100">
    <div class="absolute inset-0 weave"></div>
    <div class="absolute -top-24 -right-16 w-80 h-80 rounded-full {{ $blob }} blur-3xl"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20 grid lg:grid-cols-[1fr_auto] items-center gap-10">
        <div class="max-w-3xl">
            @if ($eyebrow)
                <span class="rise inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border {{ $pill }} text-[11px] font-extrabold tracking-wider uppercase shadow-sm">
                    <span class="w-2 h-2 rounded-full {{ $emerald ? 'bg-emerald-500' : 'bg-orange-500' }} animate-pulse"></span>{{ $eyebrow }}
                </span>
            @endif
            <h1 class="rise font-serif text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight mt-4" style="animation-delay:.1s">{{ $title }}</h1>
            @if ($desc)
                <p class="rise mt-4 text-stone-600 text-sm sm:text-base leading-relaxed" style="animation-delay:.2s">{{ $desc }}</p>
            @endif
            <div class="rise" style="animation-delay:.3s">{{ $slot }}</div>
        </div>

        <svg viewBox="0 0 240 240" class="hidden lg:block w-56 h-56" aria-hidden="true">
            <circle class="spin" cx="120" cy="120" r="110" fill="none" stroke="{{ $c1 }}" stroke-width="2" stroke-dasharray="4 10"/>
            <circle cx="120" cy="120" r="88" fill="{{ $emerald ? '#D1FAE5' : '#FFEDD5' }}"/>
            <g class="fl" style="--r:-8deg;transform-origin:120px 120px">
                <rect x="55" y="82" width="120" height="76" rx="38" fill="{{ $c1 }}"/>
                <ellipse cx="175" cy="120" rx="20" ry="38" fill="{{ $c2 }}"/>
                <ellipse cx="175" cy="120" rx="12" ry="26" fill="#FFF7ED"/>
                <ellipse cx="175" cy="120" rx="5" ry="11" fill="#9A3412" opacity=".6"/>
                <path d="M55 140c-20 6-30 26-48 28" stroke="{{ $c1 }}" stroke-width="14" stroke-linecap="round" fill="none"/>
            </g>
            <path class="fl2" d="M200 40l5 12 12 5-12 5-5 12-5-12-12-5 12-5z" fill="#FBBF24"/>
        </svg>
    </div>
</section>