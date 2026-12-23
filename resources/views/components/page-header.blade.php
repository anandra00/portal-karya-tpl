@props([
    'title',
    'subtitle' => null,
    'code' => null,
    'backHref' => null,
    'backLabel' => null,
])

<header class="bg-go-dark text-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-10 pb-14 md:pt-14 md:pb-20">
        @if($backHref && $backLabel)
            <div class="mb-5">
                <a href="{{ $backHref }}" class="inline-flex items-center gap-2 text-sm font-medium text-white/75 hover:text-white transition-colors min-h-[44px] -ml-1 px-1">
                    <x-icon name="arrow-left" class="w-4 h-4" />
                    <span>{{ $backLabel }}</span>
                </a>
            </div>
        @endif

        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">
            <div class="max-w-3xl">
                @if($code)
                    <p class="font-mono text-xs sm:text-sm text-[#F472B6] mb-3 tabular">{{ $code }}</p>
                @endif
                <h1 class="font-display font-extrabold text-white text-3xl sm:text-4xl md:text-[3rem] leading-[1.08] tracking-[-0.03em]">
                    {{ $title }}
                </h1>
                @if($subtitle)
                    <p class="mt-4 text-base sm:text-lg text-white/80 leading-relaxed max-w-2xl">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>

            @isset($actions)
                <div class="flex flex-wrap gap-3 shrink-0">
                    {{ $actions }}
                </div>
            @endisset
        </div>
    </div>

    {{-- Lembaran konten melengkung khas referensi Gojek --}}
    <div class="h-8 md:h-12 bg-paper dark:bg-night-canvas sheet-top -mb-px" aria-hidden="true"></div>
</header>
