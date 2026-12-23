@props([
    'title',
    'description' => null,
    'icon' => 'info',
    'actionHref' => null,
    'actionLabel' => null,
    'headingLevel' => 'h2',
])

<div {{ $attributes->merge(['class' => 'bg-white dark:bg-night-surface border border-rule dark:border-night-rule px-6 py-12 text-center']) }}>
    <div class="w-11 h-11 mx-auto mb-4 flex items-center justify-center border border-rule dark:border-night-rule text-ink-muted dark:text-night-muted">
        <x-icon :name="$icon" class="w-5 h-5" />
    </div>
    <{{ $headingLevel }} class="font-display font-bold text-lg text-ink dark:text-night-ink">{{ $title }}</{{ $headingLevel }}>
    @if($description)
        <p class="mt-2 text-sm text-ink-muted dark:text-night-muted max-w-md mx-auto leading-relaxed">{{ $description }}</p>
    @endif
    @if($actionHref && $actionLabel)
        <div class="mt-6">
            <x-button :href="$actionHref" variant="secondary">{{ $actionLabel }}</x-button>
        </div>
    @endif
</div>
