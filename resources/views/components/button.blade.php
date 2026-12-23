@props([
    'href' => null,
    'variant' => 'primary',
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2.5 text-sm font-bold rounded-full transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2';
    $variants = [
        'primary' => 'bg-sv text-white hover:bg-sv-hover focus-visible:outline-sv',
        'ipb' => 'bg-ipb text-white hover:bg-ipb-hover focus-visible:outline-ipb dark:bg-[#3B62C4] dark:hover:bg-[#4B72D4]',
        'ink' => 'bg-go-dark text-white hover:bg-[#1E2B3A] focus-visible:outline-go-dark dark:bg-white dark:text-go-dark dark:hover:bg-[#E8ECF2]',
        'white' => 'bg-white text-go-dark hover:bg-[#ECEFF3] focus-visible:outline-white',
        'secondary' => 'bg-white text-ink border border-rule hover:border-ink focus-visible:outline-ipb dark:bg-night-surface dark:text-night-ink dark:border-night-rule dark:hover:border-white',
        'outline-light' => 'bg-transparent text-white border border-white/40 hover:border-white focus-visible:outline-white',
        'ghost' => 'text-ink hover:text-sv underline underline-offset-4 decoration-2 px-1 dark:text-night-ink dark:hover:text-sv-dark',
        'danger' => 'bg-[#B42318] text-white hover:bg-[#912018] focus-visible:outline-[#B42318]',
    ];
    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
